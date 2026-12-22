<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Icon;
use App\Models\Role;
use App\Support\AdminCsv;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class PermissionController extends Controller
{
    public function index(Request $request): View
    {
        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'coverage' => ['nullable', Rule::in(['all', 'full', 'partial', 'none'])],
            'category_search' => ['nullable', 'string', 'max:100'],
        ]);

        $roles = Role::query()->with(['categories'])->withCount('categories');
        $search = trim($validated['search'] ?? '');
        if ($search !== '') {
            $roles->where(function ($query) use ($search): void {
                $query->where('name', 'like', '%'.$search.'%')
                    ->orWhere('slug', 'like', '%'.$search.'%');
            });
        }
        $categorySearch = trim($validated['category_search'] ?? '');
        if ($categorySearch !== '') {
            $roles->whereHas('categories', function ($category) use ($categorySearch): void {
                $category->where(function ($query) use ($categorySearch): void {
                    $query->where('name', 'like', '%'.$categorySearch.'%')
                        ->orWhere('slug', 'like', '%'.$categorySearch.'%');
                });
            });
        }
        $roles = $roles->orderBy('name')->get();
        $coverage = $validated['coverage'] ?? 'all';
        $categoryCount = Category::query()->count();
        if ($coverage === 'none') {
            $roles = $roles->filter(fn (Role $role): bool => $role->categories_count === 0);
        } elseif ($coverage === 'full' && $categoryCount > 0) {
            $roles = $roles->filter(fn (Role $role): bool => $role->categories_count === $categoryCount);
        } elseif ($coverage === 'partial') {
            $roles = $roles->filter(
                fn (Role $role): bool => $role->categories_count > 0
                    && $role->categories_count < $categoryCount,
            );
        }
        $iconRecords = Icon::query()->orderBy('name')->get(['name', 'img_url']);
        $icons = $iconRecords->pluck('img_url', 'name')->all(); 
        return view('admin.permissions.index', [
            'roles' => $roles,
            'categories' => Category::query()->orderBy('position')->orderBy('id')->get(),
            'icons' => $icons
        ]);
    }

    public function update(Request $request, Role $role): RedirectResponse
    {
        $validated = $request->validate([
            'category_ids' => ['array'],
            'category_ids.*' => ['integer', Rule::exists('categories', 'id')],
        ]);

        $role->categories()->sync(array_map('intval', $validated['category_ids'] ?? []));

        return redirect()->route('admin.permissions.index')->with('status', 'Đã cập nhật phân quyền cho vai trò '.$role->name.'.');
    }

    public function export(): StreamedResponse
    {
        $roles = Role::query()->with('categories')->orderBy('id')->get();
        $categories = Category::query()->orderBy('id')->get();
        $rows = [];

        foreach ($roles as $role) {
            foreach ($categories as $category) {
                $rows[] = [
                    $role->slug,
                    $category->slug,
                    $role->categories->contains($category->id) ? '1' : '0',
                ];
            }
        }

        return AdminCsv::download('phan-quyen.csv', ['role_slug', 'category_slug', 'allowed'], $rows);
    }

    public function import(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'file' => ['required', 'file', 'extensions:csv,txt', 'max:10240'],
        ]);
        $rows = AdminCsv::parse($validated['file'], ['role_slug', 'category_slug', 'allowed']);
        $permissions = [];
        $errors = [];

        foreach ($rows as $index => $row) {
            $validator = Validator::make($row, [
                'role_slug' => ['required', 'string', Rule::exists('roles', 'slug')],
                'category_slug' => ['required', 'string', Rule::exists('categories', 'slug')],
                'allowed' => ['required', Rule::in(['0', '1'])],
            ]);

            if ($validator->fails()) {
                $errors[] = 'Dòng '.($index + 2).': '.$validator->errors()->first();

                continue;
            }

            $data = $validator->validated();
            $pair = $data['role_slug'].'|'.$data['category_slug'];

            if (isset($permissions[$pair])) {
                $errors[] = 'Dòng '.($index + 2).': cặp vai trò/danh mục bị lặp.';

                continue;
            }

            $permissions[$pair] = $data;
        }

        if ($errors !== []) {
            throw ValidationException::withMessages(['file' => implode(' ', $errors)]);
        }

        DB::transaction(function () use ($permissions): void {
            $categoryIdsByRole = [];

            foreach ($permissions as $permission) {
                $roleId = Role::query()->where('slug', $permission['role_slug'])->value('id');
                $categoryId = Category::query()->where('slug', $permission['category_slug'])->value('id');
                $categoryIdsByRole[$roleId] ??= [];

                if ($permission['allowed'] === '1') {
                    $categoryIdsByRole[$roleId][] = $categoryId;
                }
            }

            foreach ($categoryIdsByRole as $roleId => $categoryIds) {
                Role::query()->findOrFail($roleId)->categories()->sync($categoryIds);
            }
        });

        return redirect()->route('admin.permissions.index')->with('status', 'Đã nhập phân quyền cho '.count($permissions).' cặp vai trò/danh mục.');
    }
}
