<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;   // ✅ Auth facade
use Illuminate\Support\Facades\Hash;   // ✅ for hashing passwords
use App\Models\User;                   // ✅ your User model

class AuthController extends Controller
{
    // public function showLoginForm()
    // {
    //     return view('auth.login');
    // }

    // public function showRegisterForm()
    // {
    //     return view('auth.register');
    // }

    // public function login(Request $request)
    // {
    //     $credentials = $request->validate([
    //         'user' => ['required', 'string'],
    //         'password' => ['required', 'string'],
    //     ]);

    //     // Try to login using "user" field (not default email)
    //     if (Auth::attempt(['user' => $credentials['user'], 'password' => $credentials['password']], $request->boolean('remember'))) {
    //         $request->session()->regenerate();
    //         return redirect()->intended('dashboard')
    //             ->with('success', 'Welcome back!');
    //     }

    //     return back()->withErrors([
    //         'user' => 'Invalid username or password.',
    //     ])->onlyInput('user');
    // }

    // public function register(Request $request)
    // {
    //     $data = $request->validate([
    //         'user' => 'required|string|unique:users,user',
    //         'first_name' => 'required|string|max:50',
    //         'middle_name' => 'nullable|string|max:50',
    //         'last_name' => 'required|string|max:50',
    //         'division' => 'nullable|string|max:100',
    //         'role' => 'nullable|string|in:admin,user',
    //         'email' => 'required|email|unique:users,email',
    //         'password' => 'required|string|min:6|confirmed',
    //     ]);

    //     $user = User::create([
    //         'user' => $data['user'],
    //         'first_name' => $data['first_name'],
    //         'middle_name' => $data['middle_name'] ?? null,
    //         'last_name' => $data['last_name'],
    //         'division' => $data['division'] ?? null,
    //         'role' => $data['role'] ?? 'user',
    //         'email' => $data['email'],
    //         'password' => Hash::make($data['password']),
    //     ]);

    //     Auth::login($user);

    //     return redirect()->route('dashboard')->with('success', 'Registration successful!');
    // }

    // public function logout(Request $request)
    // {
    //     Auth::logout();
    //     $request->session()->invalidate();
    //     $request->session()->regenerateToken();
    //     return redirect()->route('login')->with('success', 'You have been logged out.');
    // }
}
