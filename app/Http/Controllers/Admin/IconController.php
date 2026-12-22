<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Icon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class IconController extends Controller
{
    public function index(Request $request): View
    {
        $data = $this->query($request)->paginate(20)->withQueryString();
        $iconRecords = Icon::query()->orderBy('name')->get(['name', 'img_url']);
        $icons = $iconRecords->pluck('img_url', 'name')->all(); 
        return view('admin.icons.index', [
            'data'=> $data,
            'icons'=> $icons
        ]);
    }

    public function create(): View
    {
        return view('admin.icons.form', ['icon' => new Icon]);
    }

    public function store(Request $request): RedirectResponse
    {
        Icon::query()->create($this->validatedIconData($request));

        return redirect()->route('admin.icons.index')->with('success', 'Đã thêm biểu tượng.');
    }

    public function edit(Icon $icon): View
    {
        return view('admin.icons.form', compact('icon'));
    }

    public function update(Request $request, Icon $icon): RedirectResponse
    {
        $icon->update($this->validatedIconData($request, $icon));

        return redirect()->route('admin.icons.index')->with('success', 'Đã cập nhật biểu tượng.');
    }

    public function export(Request $request): StreamedResponse
    {
        $icons = $this->query($request)->get();

        return response()->streamDownload(function () use ($icons) {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['name', 'img_url']);
            foreach ($icons as $icon) {
                fputcsv($out, [$icon->name, $icon->img_url]);
            }
            fclose($out);
        }, 'icons.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    public function destroy(Icon $icon): RedirectResponse
    {
        $icon->delete();

        return redirect()->route('admin.icons.index')->with('success', 'Đã xóa biểu tượng.');
    }

    public function bulkDestroy(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'ids' => ['required', 'array'],
            'ids.*' => ['integer'],
        ]);

        $count = Icon::whereIn('id', $data['ids'])->delete();

        return back()->with('success', "Đã xóa {$count} biểu tượng.");
    }

    /**
     * @return array{name: string, img_url: string}
     */
    private function validatedIconData(Request $request, ?Icon $icon = null): array
    {
        $uniqueName = Rule::unique('icons', 'name');

        if ($icon !== null) {
            $uniqueName->ignore($icon);
        }

        return $request->validate([
            'name' => ['required', 'string', 'max:255', $uniqueName],
            'img_url' => ['required', 'string', 'max:20000', 'regex:/\A\s*<svg\b(?:[^>]*\/>|[^>]*>[\s\S]*<\/svg>)\s*\z/i'],
        ], [
            'img_url.regex' => 'Mã biểu tượng phải là mã SVG hợp lệ.',
        ]);
    }

    private function query(Request $request): Builder
    {
        $query = Icon::query();

        if ($request->filled('q')) {
            $query->where('name', 'like', '%'.$request->string('q').'%');
        }

        return $query->orderBy('name', $request->query('sort') === 'desc' ? 'desc' : 'asc');
    }
}
