<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Role;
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

class RoleController extends Controller
{
    public function index(): View
    {
        return view('admin.roles.index', [
            'roles' => Role::query()->withCount(['users', 'categories'])->latest('id')->paginate(10),
        ]);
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

    public function export(): StreamedResponse
    {
        $roles = Role::query()->orderBy('id')->cursor();

        return AdminCsv::download('vai-tro.csv', ['name', 'slug'], $roles->map(
            static fn (Role $role): array => [$role->name, $role->slug],
        ));
    }

    public function import(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'file' => ['required', 'file', 'extensions:csv,txt', 'max:10240'],
        ]);
        $rows = AdminCsv::parse($validated['file'], ['name', 'slug']);
        $validatedRows = [];
        $errors = [];
        $seenSlugs = [];
        $seenNames = [];

        foreach ($rows as $index => $row) {
            $slug = Str::slug($row['slug']);
            $normalizedName = strtolower($row['name']);

            if (isset($seenSlugs[$slug]) || isset($seenNames[$normalizedName])) {
                $errors[] = 'Dòng '.($index + 2).': tên hoặc slug bị lặp trong tệp.';

                continue;
            }
            $seenSlugs[$slug] = true;
            $seenNames[$normalizedName] = true;

            $role = Role::query()->where('slug', $slug)->first();
            $validator = Validator::make($row, [
                'name' => [
                    'required',
                    'string',
                    'max:100',
                    Rule::unique('roles', 'name')->ignore($role?->id),
                ],
                'slug' => ['required', 'string', 'max:100'],
            ]);

            if ($validator->fails()) {
                $errors[] = 'Dòng '.($index + 2).': '.$validator->errors()->first();

                continue;
            }

            $data = $validator->validated();
            $data['slug'] = Str::slug($data['slug']);
            $validatedRows[] = [$data, $role];
        }

        if ($errors !== []) {
            throw ValidationException::withMessages(['file' => implode(' ', $errors)]);
        }

        DB::transaction(function () use ($validatedRows): void {
            foreach ($validatedRows as [$row]) {
                Role::query()->updateOrCreate(['slug' => $row['slug']], ['name' => $row['name']]);
            }
        });

        return redirect()->route('admin.roles.index')->with('status', 'Đã nhập '.count($validatedRows).' vai trò.');
    }
}
