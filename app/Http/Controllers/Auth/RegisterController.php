<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class RegisterController extends Controller
{
    public function showRegistrationForm()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'user'        => 'required|string|unique:users,user',
            'first_name'  => 'required|string|max:255',
            'middle_name' => 'nullable|string|max:255',
            'last_name'   => 'required|string|max:255',
            'division'    => 'nullable|string|max:255',
            'email'       => 'required|email|unique:users,email',
            'role'        => 'required|in:admin,user',
            'password'    => 'required|confirmed|min:6',
        ]);

        User::create([
            'user'        => $request->user,
            'first_name'  => $request->first_name,
            'middle_name' => $request->middle_name,
            'last_name'   => $request->last_name,
            'division'    => $request->division,
            'role'        => $request->role,
            'email'       => $request->email,
            'password'    => Hash::make($request->password),
        ]);

        return back()->with('success', 'User registered successfully!');
    }
}
