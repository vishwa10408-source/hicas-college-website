<?php

namespace App\Http\Controllers\Admin;

use App\Admin\AdminPanel;
use App\Admin\FormProcessor;
use App\Admin\Settings\SettingsPage;
use App\Admin\SettingsStore;
use App\Http\Controllers\Controller;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use RuntimeException;

/** Forms that edit single values: department profile, contact details, SPYDER, HiLARICAS ... */
class SettingsController extends Controller
{
    public function __construct(private readonly SettingsStore $store, private readonly FormProcessor $forms) {}

    public function edit(string $page): View|RedirectResponse
    {
        $p = $this->page($page);

        try {
            $values = $this->store->get(array_map(fn ($f) => $f->name, $p::fields()));
        } catch (RuntimeException $e) {
            return redirect()->route('admin.dashboard')->with('error', $e->getMessage());
        }

        return view('admin.settings.edit', [
            'title' => $p::label(),
            'description' => $p::description(),
            'publicUrl' => $p::publicUrl(),
            'fields' => $p::fields(),
            'sections' => $p::sections(),
            'values' => $values,
            'action' => route('admin.settings.update', $p::slug()),
            'back' => null,
            'tokens' => [],
        ]);
    }

    public function update(Request $request, string $page): RedirectResponse
    {
        $p = $this->page($page);
        $fields = $p::fields();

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

        return redirect()->route('admin.settings.edit', $p::slug())->with('status', $p::label().' saved. The website shows the changes now.');
    }

    /** @return class-string<SettingsPage> */
    private function page(string $slug): string
    {
        return AdminPanel::settingsPages()[$slug] ?? abort(404);
    }
}
