<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function index()
    {
        return view('login');
    }

    public function proses(Request $request)
    {
        $request->validate([
            'username' => 'required',
            'password' => 'required',
        ]);

        $credentials = [
            'username' => $request->username,
            'password' => $request->password,
        ];

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            // ARAHKAN SESUAI ROLE
            if (auth()->user()->role == 'Admin') {
                return redirect()->route('admin.dashboard');
             }

            if (auth()->user()->role == 'Kepsek') {
                return redirect()->route('kepsek.dashboard');
                }


            return redirect()->route('landing');
        }

        return back()->withErrors([
            'login' => 'Username atau Password salah',
        ]);
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('landing');
    }
}
