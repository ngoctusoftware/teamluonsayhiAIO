<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Role;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class RoleController extends Controller
{
    public function index(): View
    {
        return view('admin.roles.index', [
            'roles' => Role::query()->withCount(['users', 'categories'])->latest('id')->paginate(15),
        ]);
    }

    public function create(): View
    {
        return view('admin.roles.form');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100', Rule::unique('roles', 'name')],
            'slug' => ['nullable', 'string', 'max:100', Rule::unique('roles', 'slug')],
        ]);
        $validated['slug'] = filled($validated['slug'] ?? null) ? Str::slug($validated['slug']) : Str::slug($validated['name']);

        Role::query()->create($validated);

        return redirect()->route('admin.roles.index')->with('status', 'Đã tạo vai trò.');
    }

    public function edit(Role $role): View
    {
        return view('admin.roles.form', ['role' => $role]);
    }

    public function update(Request $request, Role $role): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100', Rule::unique('roles', 'name')->ignore($role->id)],
            'slug' => ['nullable', 'string', 'max:100', Rule::unique('roles', 'slug')->ignore($role->id)],
        ]);
        $validated['slug'] = filled($validated['slug'] ?? null) ? Str::slug($validated['slug']) : Str::slug($validated['name']);
        $role->update($validated);

        return redirect()->route('admin.roles.index')->with('status', 'Đã cập nhật vai trò.');
    }

    public function destroy(Role $role): RedirectResponse
    {
        abort_if($role->slug === 'admin', 422, 'Không thể xóa vai trò Admin.');
        abort_if($role->users()->exists(), 422, 'Vai trò đang được gán cho người dùng.');
        $role->delete();

        return redirect()->route('admin.roles.index')->with('status', 'Đã xóa vai trò.');
    }
}
