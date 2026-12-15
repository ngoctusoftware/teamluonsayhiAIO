<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Role;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PermissionController extends Controller
{
    public function index(): View
    {
        return view('admin.permissions.index', [
            'roles' => Role::query()->with('categories')->orderBy('name')->get(),
            'categories' => Category::query()->orderBy('position')->orderBy('id')->get(),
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
}
