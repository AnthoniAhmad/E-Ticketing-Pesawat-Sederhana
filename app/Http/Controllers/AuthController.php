<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $data = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $user = User::query()
            ->with('role')
            ->where('email', $data['email'])
            ->first();

        if (!$user || !$user->is_active) {
            throw ValidationException::withMessages(['email' => 'Email atau password salah.']);
        }

        // Requirement: password_hash compatible (bcrypt).
        if (!password_verify($data['password'], (string) $user->password)) {
            throw ValidationException::withMessages(['email' => 'Email atau password salah.']);
        }

        Auth::login($user, true);
        $request->session()->regenerate();

        return redirect()->route($user->role?->slug === 'admin' ? 'admin.dashboard' : 'user.flights.index')
            ->with('success', 'Login berhasil.');
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'min:3', 'max:100'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email'],
            'username' => ['required', 'string', 'min:3', 'max:30', 'unique:users,username'],
            'phone' => ['required', 'string', 'min:10', 'max:20'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ]);

        $roleUser = Role::query()->where('slug', 'user')->firstOrFail();

        $user = new User();
        $user->role_id = $roleUser->id;
        $user->name = $data['name'];
        $user->email = $data['email'];
        $user->username = $data['username'];
        $user->phone = $data['phone'];
        $user->password = password_hash($data['password'], PASSWORD_BCRYPT);
        $user->is_active = true;
        $user->save();

        return redirect()->route('login')->with('success', 'Register berhasil. Silakan login.');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')->with('status', 'Kamu sudah logout.');
    }
}

