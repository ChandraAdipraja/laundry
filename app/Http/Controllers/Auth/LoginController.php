<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;


class LoginController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }
    
    public function login(Request $request)
    {
        // Lakukan autentikasi
        $credentials = $request->only('username', 'password');
    
        if (Auth::attempt($credentials)) {
            // Jika autentikasi berhasil, alihkan pengguna ke dashboard
            $user = Auth::user();
            session(['role' => $user->role]);
            return redirect()->route('dashboard')->with('success','Anda telah login sebagai ' . $user->role);
        }
        session()->flash('loginError', 'Username Atau Password Salah');
        return redirect()->back();
    }

    public function logout(Request $request) {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
    
        return redirect('/')->with('success','Anda telah logout');
    }
    
}
