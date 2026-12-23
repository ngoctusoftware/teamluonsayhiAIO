<?php

namespace App\Http\Controllers;

use App\Models\Icon;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function show()
    {
        return view('auth.index', [
            'passwordIcons' => Icon::query()
                ->whereIn('name', ['eye', 'eye-off'])
                ->pluck('img_url', 'name'),
        ]);
    }

    public function login(Request $r)
    {
        $data = $r->validate(['email' => 'required|email', 'password' => 'required']);
        if (! Auth::attempt($data)) {
            return back()->withErrors(['email' => 'Email hoặc mật khẩu không đúng.']);
        }
        $r->session()->regenerate();

        return redirect()->intended('/');
    }

    public function register(Request $r)
    {
        $data = $r->validate(['name' => 'required|max:100', 'email' => 'required|email|unique:users', 'password' => 'required|min:8|confirmed']);
        $data['password'] = Hash::make($data['password']);
        $data['role_id'] = Role::query()->where('slug', 'guest')->value('id');
        Auth::login(User::create($data));
        $r->session()->regenerate();

        return redirect('/');
    }

    public function logout(Request $r)
    {
        Auth::logout();
        $r->session()->invalidate();
        $r->session()->regenerateToken();

        return redirect()->route('login');
    }
}
