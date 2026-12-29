<?php

namespace App\Http\Controllers\Public\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Support\PhoneNumberHelper;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;

class LoginController extends Controller
{
    public function showLoginForm()
    {
        if (Auth::check()) {
            return redirect()->route('akun.index');
        }

        return view('public.auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'login' => ['required', 'string'],
            'password' => ['required', 'string'],
        ], [
            'login.required' => 'Email atau Nomor WhatsApp wajib diisi.',
            'password.required' => 'Password wajib diisi.',
        ]);

        $throttleKey = Str::transliterate('login:pelanggan:'.Str::lower($request->input('login')).'|'.$request->ip());

        // Maksimal 5 percobaan dalam 1 menit
        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            $seconds = RateLimiter::availableIn($throttleKey);

            return back()->withErrors([
                'login' => "Terlalu banyak percobaan masuk gagal. Silakan tunggu {$seconds} detik lagi.",
            ])->withInput($request->only('login', 'remember'));
        }

        $loginInput = trim($request->input('login'));
        $user = null;

        if (filter_var($loginInput, FILTER_VALIDATE_EMAIL)) {
            $user = User::where('email', Str::lower($loginInput))->first();
        } else {
            $normalizedWa = PhoneNumberHelper::normalize($loginInput);
            if ($normalizedWa) {
                $user = User::where('no_wa', $normalizedWa)->first();
            }
        }

        if (! $user || ! Hash::check($request->password, $user->password)) {
            RateLimiter::hit($throttleKey, 60);

            return back()->withErrors([
                'login' => 'Email/Nomor WhatsApp atau password yang Anda masukkan salah.',
            ])->withInput($request->only('login', 'remember'));
        }

        if (! $user->aktif) {
            return back()->withErrors([
                'login' => 'Akun Anda telah dinonaktifkan. Silakan hubungi Apotek Hafi Farma.',
            ])->withInput($request->only('login', 'remember'));
        }

        RateLimiter::clear($throttleKey);

        Auth::login($user, $request->boolean('remember'));
        $request->session()->regenerate();

        return redirect()->intended(route('akun.index'))
            ->with('success', 'Selamat datang kembali, '.$user->name.'!');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('beranda')->with('success', 'Anda telah berhasil keluar.');
    }
}
