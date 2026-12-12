<?php

namespace App\Http\Controllers\Admin;

use App\Admin\AdminPanel;
use App\Admin\FormProcessor;
use App\Admin\Resource;
use App\Http\Controllers\Controller;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use RuntimeException;

/**
 * List, add, view, edit and delete for every list module (see App\Admin\Resources).
 * URLs: /admin/content/{module}, /admin/content/{module}/create, /admin/content/{module}/{id} ...
 */
class ResourceController extends Controller
{
    public function __construct(private readonly FormProcessor $forms) {}

    public function index(Request $request, string $resource): View
    {
        $r = $this->resource($resource);
        $query = $r::query();

        // search: values are passed as bound parameters (no SQL injection); % and _ are matched literally
        if ($search = trim((string) $request->query('q'))) {
            $term = '%'.addcslashes(mb_substr($search, 0, 100), '%_\\').'%';
            $query->where(function ($q) use ($r, $term) {
                foreach ($r::searchable() as $column) {
                    $q->orWhere($column, 'like', $term);
                }
            });
        }

        foreach ($r::filters() as $column => [$label, $options]) {
            $value = $request->query($column);
            if (is_string($value) && array_key_exists($value, $options)) {
                $query->where($column, $value);
            }
        }

        $query = $r::orderIndex($query);

        return view('admin.resources.index', [
            'resource' => $r,
            'items' => $query->paginate(20)->withQueryString(),
            'search' => $search,
        ]);
    }

    public function create(string $resource): View
    {
        $r = $this->resource($resource);
        abort_unless($r::canCreate(), 404);

        return view('admin.resources.form', ['resource' => $r, 'item' => null, 'values' => []]);
    }

    public function store(Request $request, string $resource): RedirectResponse
    {
        $r = $this->resource($resource);
        abort_unless($r::canCreate(), 404);

        $item = new ($r::model())($r::defaults());

        return $this->save($request, $r, $item, 'added');
    }

    public function show(string $resource, int $id): View
    {
        $r = $this->resource($resource);

        return view('admin.resources.show', ['resource' => $r, 'item' => $this->find($r, $id)]);
    }

    public function edit(string $resource, int $id): View
    {
        $r = $this->resource($resource);
        $item = $this->find($r, $id);

        return view('admin.resources.form', [
            'resource' => $r,
            'item' => $item,
            'values' => collect($r::allFields())->mapWithKeys(fn ($f) => [$f->name => $r::formValue($item, $f)])->all(),
        ]);
    }

    public function update(Request $request, string $resource, int $id): RedirectResponse
    {
        $r = $this->resource($resource);

        return $this->save($request, $r, $this->find($r, $id), 'updated');
    }

    public function destroy(string $resource, int $id): RedirectResponse
    {
        $r = $this->resource($resource);
        abort_unless($r::canDelete(), 404);
        $item = $this->find($r, $id);
        $title = $r::title($item);
        $files = $item->getAttributes();

        try {
            $item->delete();
        } catch (QueryException $e) {
            report($e);

            return back()->with('error', 'The '.$r::singular().' could not be deleted because of a database error. Please try again.');
        }

        $this->forms->deleteUploads($files);

        return redirect()->route('admin.resources.index', $r::slug())->with('status', ucfirst($r::singular())." \"{$title}\" deleted.");
    }

    // ---------------------------------------------------------------------------------

    private function save(Request $request, string $r, Model $item, string $verb): RedirectResponse
    {
        $fields = $r::allFields();
        $current = collect($fields)->mapWithKeys(fn ($f) => [$f->name => $item->exists ? $r::formValue($item, $f) : null])->all();
        $before = $item->getAttributes();

        try {
            $values = $this->forms->process($request, $fields, $current, $r::extraRules($item->exists ? $item : null));
        } catch (RuntimeException $e) {
            // an image that passed the checks but could not be decoded
            return back()->withInput()->with('error', $e->getMessage().' Please choose a different file.');
        }

        foreach ($fields as $field) {
            $r::fill($item, $field, $values[$field->name]);
        }
        if ($r::sortable() && $item->getAttribute('sort_order') === null) {
            $item->setAttribute('sort_order', (int) $r::query()->max('sort_order') + 1);
        }

        try {
            DB::transaction(fn () => $item->save());
        } catch (QueryException $e) {
            report($e);
            $this->forms->deleteReplacedUploads($item->getAttributes(), $before);   // remove files uploaded for this failed save

            return back()->withInput()->with('error', 'The '.$r::singular().' could not be saved because of a database error. Please try again.');
        }

        $this->forms->deleteReplacedUploads($before, $item->getAttributes());

        $message = ucfirst($r::singular()).' "'.$r::title($item)."\" {$verb}.";

        return $request->input('_after') === 'new' && $r::canCreate()
            ? redirect()->route('admin.resources.create', $r::slug())->with('status', $message)
            : redirect()->route('admin.resources.index', $r::slug())->with('status', $message);
    }

    /** @return class-string<resource> */
    private function resource(string $slug): string
    {
        return AdminPanel::resources()[$slug] ?? abort(404);
    }

    private function find(string $r, int $id): Model
    {
        return $r::query()->findOrFail($id);
    }
}
