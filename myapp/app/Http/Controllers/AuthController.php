<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth; 
// use Illuminate\Container\Attributes\Auth;
use Illuminate\Http\Request;
use App\Models\User;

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

        $request->validate([
            'username' => 'required|string|unique:users,username',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6',
        ]);


        User::create([
            'username' => $request->username,
            'email'    => $request->email,
            'password' => $request->password, // gets auto-hashed
        ]);

        return redirect()->route('login')->with('success', 'Account created successfully. Please login.');
    }   

    // logout function
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->intended('login');
    }
}