<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    // -------------------------------------------------------
    // LOGIN ADMIN
    // -------------------------------------------------------

    public function showLoginAdmin()
    {
        if (Auth::guard('admin')->check()) {
            return redirect()->route('admin.dashboard');
        }
        return view('auth.login');
    }

    public function loginAdmin(Request $request)
    {
        $request->validate([
            'id_admin' => 'required|string',
            'password' => 'required|string',
        ], [
            'id_admin.required' => 'ID Admin wajib diisi.',
            'password.required' => 'Kata sandi wajib diisi.',
        ]);

        $credentials = [
            'id_admin' => $request->id_admin,
            'password' => $request->password,
        ];

        if (Auth::guard('admin')->attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->route('admin.dashboard');
        }

        return back()->with('error', 'ID Admin atau Kata Sandi salah.')
                     ->withInput($request->only('id_admin'));
    }

    public function logoutAdmin(Request $request)
    {
        Auth::guard('admin')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('admin.login');
    }

    // -------------------------------------------------------
    // LOGIN PELAPOR (nama + tanggal lahir)
    // -------------------------------------------------------

    public function showLoginPelapor()
    {
        if (Auth::guard('user')->check()) {
            return redirect()->route('pelapor.laporan.create');
        }
        return view('auth.login-pelapor');
    }

    public function loginPelapor(Request $request)
    {
        $request->validate([
            'nama'          => 'required|string',
            'tanggal_lahir' => 'required|date',
        ], [
            'nama.required'          => 'Nama wajib diisi.',
            'tanggal_lahir.required' => 'Tanggal lahir wajib diisi.',
        ]);

        // Cari user berdasarkan nama dan tanggal lahir
        $user = \App\Models\User::where('nama', $request->nama)
                                ->whereDate('tanggal_lahir', $request->tanggal_lahir)
                                ->first();

        if ($user) {
            Auth::guard('user')->login($user);
            $request->session()->regenerate();
            return redirect()->route('pelapor.laporan.create');
        }

        return back()->with('error', 'Nama atau Tanggal Lahir tidak ditemukan.')
                     ->withInput($request->only('nama'));
    }

    public function logoutPelapor(Request $request)
    {
        Auth::guard('user')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('pelapor.login');
    }
}