<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (session()->has('admin_id')) {
            return redirect()->route('admin.dashboard');
        }

        return view('admin.auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ], [
            'username.required' => 'Username wajib diisi.',
            'password.required' => 'Password wajib diisi.',
        ]);

        $admin = Admin::where('username', $request->username)->first();

        if (! $admin || ! Hash::check($request->password, $admin->password)) {
            return back()->withErrors(['login' => 'Username atau password salah.'])->withInput(['username' => $request->username]);
        }

        if (auth()->guard('web')->check()) {
            auth()->guard('web')->logout();
        }

        session([
            'admin_id' => $admin->id,
            'admin_nama' => $admin->nama,
            'admin_username' => $admin->username,
        ]);

        return redirect()->route('admin.dashboard')->with('success', 'Selamat datang, '.$admin->nama.'!');
    }

    public function logout(Request $request)
    {
        session()->flush();

        return redirect()->route('admin.login')->with('success', 'Anda telah berhasil logout.');
    }
}
