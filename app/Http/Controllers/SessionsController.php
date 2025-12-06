<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;


class SessionsController extends Controller
{
    public function create()
    {
        return view('session.login-session');
    }

public function store(Request $request)
{
    $attributes = $request->validate([
        'email' => 'required|email',
        'password' => 'required'
    ]);

    if (Auth::attempt($attributes)) {
        $request->session()->regenerate();

        $role = Auth::user()->role;

        if ($role === 'admin') {
            return redirect()->route('dashboard')->with('success', 'You are logged in.');
        }

        if ($role === 'staff') {
            return redirect()->route('user_dashboard')->with('success', 'You are logged in.');
        }

        return redirect('/')->with('success', 'You are logged in.');
    }

    return back()->withErrors(['email' => 'Email or password invalid.']);
}



    public function destroy()
    {

        Auth::logout();

        return redirect('/login')->with(['success'=>'You\'ve been logged out.']);
    }
}
