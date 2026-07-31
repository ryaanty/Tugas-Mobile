<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    // Halaman Login
    public function login()
    {
        return view('auth.login');
    }

    // Proses Login
    public function authenticate(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials)) {

            $request->session()->regenerate();

            $user = Auth::user();

            switch ($user->role) {

                case 'admin':
                    return redirect('/admin');

                case 'operator':
                    return redirect('/operator');

                case 'dosen':
                    return redirect('/dosen');

                case 'mahasiswa':
                    return redirect('/mahasiswa');

                default:
                    Auth::logout();
                    return redirect('/login')
                        ->with('error', 'Role tidak dikenali.');
            }
        }

        return back()->with('error', 'Email atau Password salah!');
    }

    // Dashboard
    public function dashboard()
    {
        return view('auth.dashboard');
    }

    // Logout
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }
}