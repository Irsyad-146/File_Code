<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (Auth::check()) {
            return $this->arahkanSesuaiPeran(Auth::user()->peran_user);
        }
        return view('auth.login');
    }
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'username' => 'required|string',
            'password' => 'required|string',
            'kode_akses' => 'required|string',
        ], [
            'email.required' => 'Email harus diisi.',
            'email.email' => 'Format email tidak valid.',
            'username.required' => 'Username harus diisi.',
            'password.required' => 'Password harus diisi.',
            'kode_akses.required' => 'Kode akses harus diisi.',
        ]);
        $user = User::where('email', $request->email)
            ->where('username', $request->username)
            ->where('kode_akses', $request->kode_akses)
            ->first();
        if (!$user || !Hash::check($request->password, $user->password)) {
            return back()->withErrors(['login' => 'Email, username, kode akses, atau password salah.'])->withInput($request->except('password'));
        }
        Auth::login($user);
        $request->session()->regenerate();
        return $this->arahkanSesuaiPeran($user->peran_user);
    }
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login')->with('success', 'Anda telah berhasil logout.');
    }
    private function ArahkanSesuaiPeran($peran)
    {
        return match ($peran) {
            'admin' => redirect()->route('admin.dashboard'),
            'manajer' => redirect()->route('manajer.analitik'),
            'supplier' => redirect()->route('supplier.dashboard'),
            'distributor' => redirect()->route('distributor.dashboard'),
            default => redirect()->route('login'),
        };
    }
}
