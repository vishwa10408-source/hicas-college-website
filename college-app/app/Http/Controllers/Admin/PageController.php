<?php

namespace App\Http\Controllers\Admin;

use App\Admin\FormProcessor;
use App\Admin\PageEditor;
use App\Admin\SettingsStore;
use App\Http\Controllers\Controller;
use App\Support\PageContent;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use RuntimeException;

/** Website pages > Page text & banners: the wording and page photos of every public page. */
class PageController extends Controller
{
    public function __construct(private readonly SettingsStore $store, private readonly FormProcessor $forms) {}

    public function index(): View
    {
        return view('admin.pages.index', ['pages' => PageContent::PAGES]);
    }

    public function edit(string $page): View|RedirectResponse
    {
        abort_unless(PageEditor::exists($page), 404);
        $fields = PageEditor::fields($page);

        try {
            $values = $this->store->get(array_map(fn ($f) => $f->name, $fields));
        } catch (RuntimeException $e) {
            return redirect()->route('admin.pages.index')->with('error', $e->getMessage());
        }

        return view('admin.settings.edit', [
            'title' => PageEditor::label($page),
            'description' => 'The fixed wording and photos of this page. Lists such as faculty, notices or events are edited in their own sections.',
            'publicUrl' => route(PageContent::PAGES[$page][1]),
            'fields' => $fields,
            'sections' => PageEditor::sections($page),
            'values' => $values,
            'action' => route('admin.pages.update', $page),
            'back' => route('admin.pages.index'),
            'tokens' => PageContent::tokenNames($page),
        ]);
    }

    public function update(Request $request, string $page): RedirectResponse
    {
        abort_unless(PageEditor::exists($page), 404);
        $fields = PageEditor::fields($page);

        try {
            $current = $this->store->get(array_map(fn ($f) => $f->name, $fields));
            $values = $this->forms->process($request, $fields, $current);
            [$before, $after] = $this->store->put($values);
        } catch (QueryException $e) {
            report($e);

            return back()->withInput()->with('error', 'The changes could not be saved because of a database error. Please try again.');
        } catch (RuntimeException $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }

        $this->forms->deleteReplacedUploads($before, $after);

        return redirect()->route('admin.pages.edit', $page)->with('status', PageEditor::label($page).' page text saved. The website shows the changes now.');
    }
}
