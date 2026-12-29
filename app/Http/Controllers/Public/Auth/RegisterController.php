<?php

namespace App\Http\Controllers\Public\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Support\PhoneNumberHelper;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class RegisterController extends Controller
{
    public function showRegistrationForm()
    {
        if (Auth::check()) {
            return redirect()->route('akun.index');
        }

        return view('public.auth.register');
    }

    public function register(Request $request)
    {
        $normalizedWa = PhoneNumberHelper::normalize($request->no_wa);

        $request->merge(['normalized_wa' => $normalizedWa]);

        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'no_wa' => ['required', 'string'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'setuju_privasi' => ['accepted'],
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'email.required' => 'Alamat email wajib diisi.',
            'email.email' => 'Format alamat email tidak valid.',
            'email.unique' => 'Alamat email sudah terdaftar. Silakan gunakan email lain atau login.',
            'no_wa.required' => 'Nomor WhatsApp wajib diisi.',
            'password.required' => 'Password wajib diisi.',
            'password.min' => 'Password minimal terdiri dari 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
            'setuju_privasi.accepted' => 'Anda harus menyetujui Kebijakan Privasi untuk mendaftar.',
        ]);

        if (! PhoneNumberHelper::isValid($normalizedWa)) {
            throw ValidationException::withMessages([
                'no_wa' => 'Format nomor WhatsApp tidak valid. Gunakan format Indonesia (misal: 08123456789 atau 628123456789).',
            ]);
        }

        if (User::where('no_wa', $normalizedWa)->exists()) {
            throw ValidationException::withMessages([
                'no_wa' => 'Nomor WhatsApp sudah terdaftar. Silakan gunakan nomor lain atau login.',
            ]);
        }

        $user = User::create([
            'name' => trim($request->name),
            'email' => strtolower(trim($request->email)),
            'no_wa' => $normalizedWa,
            'password' => Hash::make($request->password),
            'role' => 'pelanggan',
            'aktif' => true,
            'setuju_privasi' => true,
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->intended(route('akun.index'))
            ->with('success', 'Pendaftaran akun berhasil! Selamat datang di Apotek Hafi Farma.');
    }
}
