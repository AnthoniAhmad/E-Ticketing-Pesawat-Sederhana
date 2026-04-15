<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;

class AdminUserController extends Controller
{
    public function index()
    {
        $roles = Role::query()->orderBy('id')->get();
        $users = User::query()->with('role')->orderByDesc('id')->paginate(15);
        return view('admin.users.index', compact('users', 'roles'));
    }

    public function toggleActive(User $user)
    {
        $user->is_active = !$user->is_active;
        $user->save();
        return back()->with('success', 'Status user diubah.');
    }

    public function setRole(Request $request, User $user)
    {
        $data = $request->validate([
            'role_id' => ['required', 'integer', 'exists:roles,id'],
        ]);
        $user->role_id = (int) $data['role_id'];
        $user->save();
        return back()->with('success', 'Role user diubah.');
    }
}

