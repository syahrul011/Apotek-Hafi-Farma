<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Support\PhoneNumberHelper;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class AkunController extends Controller
{
    public function index()
    {
        $user = Auth::user()->load(['addresses' => function ($q) {
            $q->orderByDesc('is_utama')->latest();
        }]);

        return view('public.akun.index', compact('user'));
    }

    public function profil()
    {
        $user = Auth::user();

        return view('public.akun.profil', compact('user'));
    }

    public function updateProfil(Request $request)
    {
        $user = Auth::user();

        $normalizedWa = PhoneNumberHelper::normalize($request->no_wa);

        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($user->id),
            ],
            'no_wa' => ['required', 'string'],
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email ini sudah digunakan oleh akun lain.',
            'no_wa.required' => 'Nomor WhatsApp wajib diisi.',
        ]);

        if (! PhoneNumberHelper::isValid($normalizedWa)) {
            throw ValidationException::withMessages([
                'no_wa' => 'Format nomor WhatsApp tidak valid. Gunakan format Indonesia (misal: 08123456789 atau 628123456789).',
            ]);
        }

        // Cek keunikan no_wa untuk user lain
        $waExists = DB::table('users')
            ->where('no_wa', $normalizedWa)
            ->where('id', '!=', $user->id)
            ->exists();

        if ($waExists) {
            throw ValidationException::withMessages([
                'no_wa' => 'Nomor WhatsApp ini sudah digunakan oleh akun lain.',
            ]);
        }

        $user->update([
            'name' => trim($request->name),
            'email' => strtolower(trim($request->email)),
            'no_wa' => $normalizedWa,
        ]);

        return back()->with('success', 'Profil Anda berhasil diperbarui.');
    }

    public function updatePassword(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'current_password' => ['required', 'string'],
            'password' => ['required', 'string', 'min:8', 'confirmed', 'different:current_password'],
        ], [
            'current_password.required' => 'Password saat ini wajib diisi.',
            'password.required' => 'Password baru wajib diisi.',
            'password.min' => 'Password baru minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password baru tidak cocok.',
            'password.different' => 'Password baru harus berbeda dengan password saat ini.',
        ]);

        if (! Hash::check($request->current_password, $user->password)) {
            throw ValidationException::withMessages([
                'current_password' => 'Password saat ini yang Anda masukkan salah.',
            ]);
        }

        $user->update([
            'password' => Hash::make($request->password),
        ]);

        return back()->with('success', 'Password Anda berhasil diubah.');
    }

    public function alamat()
    {
        $user = Auth::user();
        $addresses = $user->addresses()->orderByDesc('is_utama')->latest()->get();

        return view('public.akun.alamat', compact('user', 'addresses'));
    }

    public function storeAlamat(Request $request)
    {
        $user = Auth::user();

        $normalizedWa = PhoneNumberHelper::normalize($request->no_wa);

        $request->validate([
            'label' => ['required', 'string', 'max:50'],
            'nama_penerima' => ['required', 'string', 'max:255'],
            'no_wa' => ['required', 'string'],
            'alamat_lengkap' => ['required', 'string'],
            'catatan' => ['nullable', 'string', 'max:255'],
            'is_utama' => ['nullable', 'boolean'],
        ], [
            'label.required' => 'Label alamat (misal: Rumah, Kantor) wajib diisi.',
            'nama_penerima.required' => 'Nama penerima wajib diisi.',
            'no_wa.required' => 'Nomor telepon/WhatsApp penerima wajib diisi.',
            'alamat_lengkap.required' => 'Alamat lengkap wajib diisi.',
        ]);

        if (! PhoneNumberHelper::isValid($normalizedWa)) {
            throw ValidationException::withMessages([
                'no_wa' => 'Format nomor WhatsApp penerima tidak valid (misal: 08123456789).',
            ]);
        }

        $isFirst = $user->addresses()->count() === 0;
        $isUtama = $isFirst || $request->boolean('is_utama');

        DB::transaction(function () use ($user, $request, $normalizedWa, $isUtama) {
            if ($isUtama) {
                $user->addresses()->update(['is_utama' => false]);
            }

            $user->addresses()->create([
                'label' => trim($request->label),
                'nama_penerima' => trim($request->nama_penerima),
                'no_wa' => $normalizedWa,
                'alamat_lengkap' => trim($request->alamat_lengkap),
                'catatan' => $request->filled('catatan') ? trim($request->catatan) : null,
                'is_utama' => $isUtama,
            ]);
        });

        return back()->with('success', 'Alamat pengiriman berhasil ditambahkan.');
    }

    public function updateAlamat(Request $request, $id)
    {
        $user = Auth::user();
        $address = $user->addresses()->findOrFail($id);

        $normalizedWa = PhoneNumberHelper::normalize($request->no_wa);

        $request->validate([
            'label' => ['required', 'string', 'max:50'],
            'nama_penerima' => ['required', 'string', 'max:255'],
            'no_wa' => ['required', 'string'],
            'alamat_lengkap' => ['required', 'string'],
            'catatan' => ['nullable', 'string', 'max:255'],
            'is_utama' => ['nullable', 'boolean'],
        ], [
            'label.required' => 'Label alamat wajib diisi.',
            'nama_penerima.required' => 'Nama penerima wajib diisi.',
            'no_wa.required' => 'Nomor telepon/WhatsApp penerima wajib diisi.',
            'alamat_lengkap.required' => 'Alamat lengkap wajib diisi.',
        ]);

        if (! PhoneNumberHelper::isValid($normalizedWa)) {
            throw ValidationException::withMessages([
                'no_wa' => 'Format nomor WhatsApp penerima tidak valid.',
            ]);
        }

        $isUtama = $request->boolean('is_utama');

        DB::transaction(function () use ($user, $address, $request, $normalizedWa, $isUtama) {
            if ($isUtama) {
                $user->addresses()->where('id', '!=', $address->id)->update(['is_utama' => false]);
            }

            $address->update([
                'label' => trim($request->label),
                'nama_penerima' => trim($request->nama_penerima),
                'no_wa' => $normalizedWa,
                'alamat_lengkap' => trim($request->alamat_lengkap),
                'catatan' => $request->filled('catatan') ? trim($request->catatan) : null,
                'is_utama' => $isUtama || $address->is_utama,
            ]);
        });

        return back()->with('success', 'Alamat pengiriman berhasil diperbarui.');
    }

    public function destroyAlamat($id)
    {
        $user = Auth::user();
        $address = $user->addresses()->findOrFail($id);

        $wasUtama = $address->is_utama;
        $address->delete();

        // Jika alamat yang dihapus adalah alamat utama, jadikan alamat lain sebagai utama jika ada
        if ($wasUtama) {
            $another = $user->addresses()->first();
            if ($another) {
                $another->update(['is_utama' => true]);
            }
        }

        return back()->with('success', 'Alamat berhasil dihapus.');
    }

    public function setAlamatUtama($id)
    {
        $user = Auth::user();
        $address = $user->addresses()->findOrFail($id);

        DB::transaction(function () use ($user, $address) {
            $user->addresses()->update(['is_utama' => false]);
            $address->update(['is_utama' => true]);
        });

        return back()->with('success', 'Alamat utama berhasil diubah.');
    }
}
