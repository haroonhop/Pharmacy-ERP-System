<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;

class ProfileController extends Controller
{
    public function show()
    {
        $userId = Session::get('user_id');
        $user = User::find($userId);
        return view('profile.index', compact('user'));
    }

    public function update(Request $request)
    {
        $userId = Session::get('user_id');
        $user = User::findOrFail($userId);

        $request->validate([
            'username' => 'required|string|max:255|unique:users,username,' . $userId . ',user_id',
            'current_password' => 'nullable|required_with:new_password',
            'new_password' => 'nullable|min:6|confirmed',
        ]);

        if ($request->filled('new_password')) {
            if (!Hash::check($request->current_password, $user->password)) {
                return back()->with('error', 'Current password does not match.');
            }
            $user->password = Hash::make($request->new_password);
        }

        $user->username = $request->username;
        $user->save();

        Session::put('username', $user->username);

        return back()->with('success', 'Profile updated successfully.');
    }
}
