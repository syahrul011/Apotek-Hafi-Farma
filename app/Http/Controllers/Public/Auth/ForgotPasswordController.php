<?php

namespace App\Http\Controllers\Public\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;

class ForgotPasswordController extends Controller
{
    public function showLinkRequestForm()
    {
        return view('public.auth.forgot-password');
    }

    public function sendResetLinkEmail(Request $request)
    {
        $request->validate([
            'email' => ['required', 'email'],
        ], [
            'email.required' => 'Alamat email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
        ]);

        $status = Password::sendResetLink(
            $request->only('email')
        );

        if ($status === Password::RESET_LINK_SENT) {
            $msg = 'Tautan untuk menyetel ulang password telah dikirim ke email Anda.';
            if (config('mail.default') === 'log' || config('mail.mailer') === 'log') {
                $msg .= ' (Catatan: Pengiriman email saat ini dalam mode LOG. Link reset dapat dilihat di storage/logs/laravel.log)';
            }

            return back()->with('status', $msg);
        }

        return back()->withErrors(['email' => __($status)]);
    }
}
