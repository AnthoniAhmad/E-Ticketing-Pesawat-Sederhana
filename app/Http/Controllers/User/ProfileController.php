<?php

declare(strict_types=1);

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ProfileController extends Controller
{
    public function show(Request $request)
    {
        return view('user.profile.show', ['user' => $request->user()]);
    }

    public function update(Request $request)
    {
        $user = $request->user();

        $data = $request->validate([
            'name' => ['required', 'string', 'min:3', 'max:100'],
            'username' => ['required', 'string', 'min:3', 'max:30', 'unique:users,username,' . $user->id],
            'phone' => ['required', 'string', 'min:10', 'max:20'],
        ]);

        $user->fill($data);
        $user->save();

        return back()->with('success', 'Profil berhasil diperbarui.');
    }
}

