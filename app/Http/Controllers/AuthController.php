<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $remember = $request->has('remember');

        if (! Auth::attempt($credentials, $remember)) {
            return back()
                ->withErrors(['email' => 'Email atau password salah.'])
                ->onlyInput('email');
        }

        // Pastikan hanya admin dan pengasuh yang bisa masuk
        $role = Auth::user()->role;
        if (! in_array($role, ['admin', 'pengasuh'])) {
            $this->clearSession($request);

            return back()
                ->withErrors(['email' => 'Akun ini belum memiliki hak akses.'])
                ->onlyInput('email');
        }

        $request->session()->regenerate();

        return redirect()->intended(route('dashboard'))
            ->with('success', 'Selamat datang, ' . Auth::user()->name . '.');
    }

    public function logout(Request $request)
    {
        $this->clearSession($request);

        return redirect()->route('login');
    }

    private function clearSession(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
    }
}