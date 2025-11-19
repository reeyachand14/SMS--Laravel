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
        return view('welcome');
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

    // logout function
    public function logout(Request $request)
    {

        return redirect()->intended('login');
    }
}