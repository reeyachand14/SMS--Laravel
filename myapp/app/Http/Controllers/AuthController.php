<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth; 
// use Illuminate\Container\Attributes\Auth;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    //login function
    public function login()
    {
        return view('auth.login');
    }

    public function loginSubmit(Request $request)
    {
        // Authentication logic here
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|min:6',
        ]);

        if (Auth::attempt($request->only('email', 'password'))) {
            // Authentication passed...
            $request->session()->regenerate();
            return redirect()->intended('dashboard');
        }

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ]);
    }

    // signup function
    public function signup()
    {
        return view('auth.signup');
    }

    public function signupSubmit(Request $request)
    {
        // Validation logic here
        $request->validate([
            'username' => 'required|string|max:255|unique:users,username',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6|confirmed',
        ]);

        // User creation logic here
        \App\Models\User::create([
            'username' => $request->username,
            'email' => $request->email,
            'password' => bcrypt($request->password),
        ]);

        return redirect()->route('login')->with('success', 'Account created successfully. Please login.');
    }   

    // logout function
    public function logout(Request $request)
    {

        return redirect()->intended('login');
    }
}