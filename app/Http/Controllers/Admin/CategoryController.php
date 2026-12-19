<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Support\AdminCsv;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class CategoryController extends Controller
{
    private const LINK_VALIDATION_RULES = [
        'nullable',
        'string',
        'max:255',
        'regex:/^(?:https?:\/\/[^\/\s?#]+(?:[\/?#][^\s]*)?|\/(?!\/)[^\s]*)$/i',
    ];

    public function index(): View
    {
        $otherCategories = Category::query()
            ->with('roles:id,name')
            ->where('root_only', false)
            ->orderBy('position')
            ->orderBy('id')
            ->paginate(10, ['*'], 'other_page');
        $rootCategories = Category::query()
            ->with('roles:id,name')
            ->where('root_only', true)
            ->orderBy('position')
            ->orderBy('id')
            ->paginate(10, ['*'], 'root_page');

        return view('admin.categories.index', [
            'categories' => $otherCategories->getCollection()->concat($rootCategories->getCollection()),
            'otherCategories' => $otherCategories,
            'rootCategories' => $rootCategories,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100', Rule::unique('categories', 'name')],
            'slug' => ['nullable', 'string', 'max:100', Rule::unique('categories', 'slug')],
            'icon' => ['nullable', 'string', 'max:50'],
            'link' => self::LINK_VALIDATION_RULES,
            'root_only' => ['sometimes', 'boolean'],
        ]);
        $validated['root_only'] = $request->boolean('root_only');
        $validated['slug'] = filled($validated['slug'] ?? null) ? Str::slug($validated['slug']) : Str::slug($validated['name']);
        $validated['position'] = (Category::query()->max('position') ?? 0) + 1;

        Category::query()->create($validated);

        return redirect()->route('admin.categories.index')->with('status', 'Đã tạo danh mục.');
    }

    public function update(Request $request, Category $category): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100', Rule::unique('categories', 'name')->ignore($category->id)],
            'slug' => ['nullable', 'string', 'max:100', Rule::unique('categories', 'slug')->ignore($category->id)],
            'icon' => ['nullable', 'string', 'max:50'],
            'link' => self::LINK_VALIDATION_RULES,
            'root_only' => ['sometimes', 'boolean'],
        ]);
        $validated['root_only'] = $request->boolean('root_only');
        $validated['slug'] = filled($validated['slug'] ?? null) ? Str::slug($validated['slug']) : Str::slug($validated['name']);
        $category->update($validated);

        return redirect()->route('admin.categories.index')->with('status', 'Đã cập nhật danh mục.');
    }

    public function destroy(Category $category): RedirectResponse
    {
        $category->delete();

        return redirect()->route('admin.categories.index')->with('status', 'Đã xóa danh mục.');
    }

    public function export(): StreamedResponse
    {
        $categories = Category::query()->orderBy('position')->orderBy('id')->cursor();

        return AdminCsv::download('danh-muc.csv', ['name', 'slug', 'icon', 'link', 'position', 'root_only'], $categories->map(
            static fn (Category $category): array => [
                $category->name,
                $category->slug,
                $category->icon ?? '',
                $category->link ?? '',
                $category->position,
                $category->root_only ? '1' : '0',
            ],
        ));
    }

    public function import(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'file' => ['required', 'file', 'extensions:csv,txt', 'max:10240'],
        ]);
        $rows = AdminCsv::parse($validated['file'], ['name', 'slug', 'icon', 'position']);
        $validatedRows = [];
        $errors = [];
        $seenSlugs = [];
        $seenNames = [];

        foreach ($rows as $index => $row) {
            $slug = Str::slug($row['slug']);
            $normalizedName = strtolower($row['name']);
            $row['position'] = $row['position'] === '' ? null : $row['position'];
            if (array_key_exists('link', $row)) {
                $row['link'] = $row['link'] === '' ? null : $row['link'];
            }

            if (isset($seenSlugs[$slug]) || isset($seenNames[$normalizedName])) {
                $errors[] = 'Dòng '.($index + 2).': tên hoặc slug bị lặp trong tệp.';

                continue;
            }
            $seenSlugs[$slug] = true;
            $seenNames[$normalizedName] = true;

            $category = Category::query()->where('slug', $slug)->first();
            $validator = Validator::make($row, [
                'name' => [
                    'required',
                    'string',
                    'max:100',
                    Rule::unique('categories', 'name')->ignore($category?->id),
                ],
                'slug' => ['required', 'string', 'max:100'],
                'icon' => ['nullable', 'string', 'max:50'],
                'link' => ['sometimes', ...self::LINK_VALIDATION_RULES],
                'position' => ['nullable', 'integer', 'min:1'],
                'root_only' => ['sometimes', Rule::in(['0', '1'])],
            ]);

            if ($validator->fails()) {
                $errors[] = 'Dòng '.($index + 2).': '.$validator->errors()->first();

                continue;
            }

            $data = $validator->validated();
            $data['slug'] = Str::slug($data['slug']);
            $validatedRows[] = [$data, $category];
        }

        if ($errors !== []) {
            throw ValidationException::withMessages(['file' => implode(' ', $errors)]);
        }

        DB::transaction(function () use ($validatedRows): void {
            foreach ($validatedRows as [$row, $category]) {
                if ($category) {
                    if ($row['position'] === null) {
                        unset($row['position']);
                    }
                    $category->update($row);

                    continue;
                }

                $row['position'] ??= (Category::query()->max('position') ?? 0) + 1;
                Category::query()->create($row);
            }
        });

        return redirect()->route('admin.categories.index')->with('status', 'Đã nhập '.count($validatedRows).' danh mục.');
    }
}
