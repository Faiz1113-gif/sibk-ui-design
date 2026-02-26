<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{

    // ================= LOGIN =================
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        $user = User::where('email', $request->email)->first();

        if ($user && Hash::check($request->password, $user->password)) {

            $request->session()->regenerate();

            session([
                'user_id' => $user->id,
                'user_name' => $user->name
            ]);

            return redirect()->route('dashboard');
        }

        return back()->with('error', 'Email atau password salah');
    }

    // ================= REGISTER =================
    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6|confirmed'
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password)
        ]);

        return redirect()->route('login')->with('success', 'Registrasi berhasil');
    }

    // ================= FORGOT PASSWORD =================
    public function showForgot()
    {
        return view('auth.forgot-password');
    }

    public function forgot(Request $request)
    {
        $request->validate([
            'email' => 'required|email'
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user) {
            return back()->with('error', 'Email tidak ditemukan');
        }

        session(['reset_email' => $request->email]);

        return redirect()->route('password.reset.form');
    }

    // ================= RESET PASSWORD =================
    public function showReset()
    {
        if (!session('reset_email')) {
            return redirect()->route('login')->with('error', 'Session reset tidak ditemukan');
        }

        return view('auth.reset-password');
    }

    public function reset(Request $request)
    {
        $request->validate([
            'password' => 'required|min:6|confirmed'
        ]);

        $email = session('reset_email');

        if (!$email) {
            return redirect()->route('login')->with('error', 'Session reset tidak ditemukan');
        }

        $user = User::where('email', $email)->first();

        if (!$user) {
            return redirect()->route('login')->with('error', 'User tidak ditemukan');
        }

        $user->update([
            'password' => Hash::make($request->password)
        ]);

        session()->forget('reset_email');

        return redirect()->route('login')->with('success', 'Password berhasil direset');
    }

    // ================= LOGOUT =================
    public function logout(Request $request)
    {
        session()->flush();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}