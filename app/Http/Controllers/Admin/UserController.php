<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Icon;
use App\Models\Role;
use App\Models\User;
use App\Support\AdminCsv;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class UserController extends Controller
{
    public function index(Request $request): View
    {
        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'role_id' => ['nullable', 'integer', Rule::exists('roles', 'id')],
            'admin_status' => ['nullable', Rule::in(['all', 'admin', 'member'])],
        ]);

        $users = User::query()->with('role');
        $search = trim($validated['search'] ?? '');
        if ($search !== '') {
            $users->where(function ($query) use ($search): void {
                $query->where('name', 'like', '%'.$search.'%')
                    ->orWhere('email', 'like', '%'.$search.'%');
            });
        }
        if (isset($validated['role_id'])) {
            $users->where('role_id', $validated['role_id']);
        }
        if (($validated['admin_status'] ?? 'all') === 'admin') {
            $users->where(function ($query): void {
                $query->where('is_admin', true)
                    ->orWhereHas('role', fn ($role) => $role->whereIn('slug', ['admin', 'root']));
            });
        } elseif (($validated['admin_status'] ?? 'all') === 'member') {
            $users->where('is_admin', false)
                ->where(function ($query): void {
                    $query->whereDoesntHave('role')
                        ->orWhereHas('role', fn ($role) => $role->whereNotIn('slug', ['admin', 'root']));
                });
        }

        $iconRecords = Icon::query()->orderBy('name')->get(['name', 'img_url']);
        $icons = $iconRecords->pluck('img_url', 'name')->all();        
        

        return view('admin.users.index', [
            'users' => $users->latest('id')->paginate(10)->withQueryString(),
            'roles' => Role::query()->orderBy('name')->get(),
            'icons' => $icons,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')],
            'password' => ['required', 'string', 'min:8'],
            'role_id' => ['nullable', 'integer', Rule::exists('roles', 'id')],
            'is_admin' => ['nullable', 'boolean'],
        ]);

        $user = User::query()->make($validated);
        $user->is_admin = $request->boolean('is_admin');
        $user->save();

        return redirect()->route('admin.users.index')->with('status', 'Đã tạo người dùng.');
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'password' => ['nullable', 'string', 'min:8'],
            'role_id' => ['nullable', 'integer', Rule::exists('roles', 'id')],
            'is_admin' => ['nullable', 'boolean'],
        ]);

        if (empty($validated['password'])) {
            unset($validated['password']);
        }
        $isAdmin = $request->boolean('is_admin');
        unset($validated['is_admin']);
        $user->fill($validated);
        $user->is_admin = $isAdmin;
        $user->save();

        return redirect()->route('admin.users.index')->with('status', 'Đã cập nhật người dùng.');
    }

    public function destroy(Request $request, User $user): RedirectResponse
    {
        abort_if($request->user()?->is($user), 422, 'Không thể xóa chính tài khoản đang đăng nhập.');
        $user->delete();

        return redirect()->route('admin.users.index')->with('status', 'Đã xóa người dùng.');
    }

    public function bulkDestroy(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'ids' => ['required', 'array', 'min:1'],
            'ids.*' => ['integer', 'distinct', Rule::exists('users', 'id')],
        ]);

        abort_if(
            in_array($request->user()?->id, array_map('intval', $validated['ids']), true),
            422,
            'Không thể xóa chính tài khoản đang đăng nhập.',
        );

        $deletedCount = User::query()->whereKey($validated['ids'])->delete();

        return redirect()->route('admin.users.index')->with(
            'status',
            'Đã xóa '.$deletedCount.' người dùng.',
        );
    }

    public function export(): StreamedResponse
    {
        $users = DB::table('users')
            ->leftJoin('roles', 'roles.id', '=', 'users.role_id')
            ->orderBy('users.id')
            ->select(['users.name', 'users.email', 'roles.slug as role_slug', 'users.is_admin'])
            ->cursor();

        return AdminCsv::download('nguoi-dung.csv', ['name', 'email', 'password', 'role_slug', 'is_admin'], $users->map(
            static fn (object $user): array => [
                $user->name,
                $user->email,
                '',
                $user->role_slug ?? '',
                $user->is_admin ? '1' : '0',
            ],
        ));
    }

    public function import(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'file' => ['required', 'file', 'extensions:csv,txt', 'max:10240'],
        ]);
        $rows = AdminCsv::parse($validated['file'], ['name', 'email', 'password', 'role_slug', 'is_admin']);
        $validatedRows = [];
        $errors = [];
        $seenEmails = [];

        foreach ($rows as $index => $row) {
            $normalizedEmail = strtolower($row['email']);

            if (isset($seenEmails[$normalizedEmail])) {
                $errors[] = 'Dòng '.($index + 2).': email bị lặp trong tệp.';

                continue;
            }
            $seenEmails[$normalizedEmail] = true;
            $row['password'] = $row['password'] === '' ? null : $row['password'];
            $row['role_slug'] = $row['role_slug'] === '' ? null : $row['role_slug'];

            $user = User::query()->where('email', $row['email'])->first();
            $validator = Validator::make($row, [
                'name' => ['required', 'string', 'max:100'],
                'email' => [
                    'required',
                    'email',
                    'max:255',
                    Rule::unique('users', 'email')->ignore($user?->id),
                ],
                'password' => [$user ? 'nullable' : 'required', 'string', 'min:8'],
                'role_slug' => ['nullable', Rule::exists('roles', 'slug')],
                'is_admin' => ['required', 'boolean'],
            ]);

            if ($validator->fails()) {
                $errors[] = 'Dòng '.($index + 2).': '.$validator->errors()->first();

                continue;
            }

            $validatedRows[] = [$validator->validated(), $user];
        }

        if ($errors !== []) {
            throw ValidationException::withMessages(['file' => implode(' ', $errors)]);
        }

        DB::transaction(function () use ($validatedRows): void {
            foreach ($validatedRows as [$row, $user]) {
                $user ??= new User;
                $user->name = $row['name'];
                $user->email = $row['email'];
                $user->role_id = filled($row['role_slug'])
                    ? Role::query()->where('slug', $row['role_slug'])->value('id')
                    : null;
                $user->is_admin = in_array($row['is_admin'], [true, 1, '1'], true);

                if (filled($row['password'])) {
                    $user->password = $row['password'];
                }

                $user->save();
            }
        });

        return redirect()->route('admin.users.index')->with('status', 'Đã nhập '.count($validatedRows).' người dùng.');
    }
}
