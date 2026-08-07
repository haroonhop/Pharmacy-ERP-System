<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }
    
    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required',
            'password' => 'required'
        ]);
        
        $user = User::where('username', $request->username)->first();
        
        if ($user && Hash::check($request->password, $user->password)) {
            Session::put('user_id', $user->user_id);
            Session::put('username', $user->username);
            Session::put('role', $user->role);
            return redirect()->route('dashboard');
        }
        
        return back()->with('error', 'Invalid credentials');
    }
    
    public function logout()
    {
        Session::flush();
        return redirect()->route('login');
    }
    
    public function showRegister()
    {
        return view('auth.register');
    }
    
    public function register(Request $request)
    {
        $request->validate([
            'username' => 'required|unique:users',
            'password' => 'required|min:6',
        ]);
        
        User::create([
            'username' => $request->username,
            'password' => Hash::make($request->password),
            'role' => 'pharmacist'
        ]);
        
        return redirect()->route('login')->with('success', 'Registration successful. Your account has been created. Please log in to continue.');
    }
}