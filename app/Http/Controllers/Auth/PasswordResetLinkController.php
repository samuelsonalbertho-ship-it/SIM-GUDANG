<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Password;
use Illuminate\View\View;

class PasswordResetLinkController extends Controller
{
    public function create(): View
    {
        return view('auth.forgot-password');
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'email' => ['required', 'email'],
        ], [
            'email.required' => 'Alamat email wajib diisi.',
            'email.email' => 'Format alamat email tidak valid.',
        ]);

        $user = User::where('email', $request->email)->first();

        if (! $user) {
            return back()->withInput($request->only('email'))
                ->withErrors(['email' => 'Email tidak terdaftar dalam sistem.']);
        }

        if ($user->status !== 'Aktif') {
            return back()->withInput($request->only('email'))
                ->withErrors(['email' => 'Akun Anda berstatus Nonaktif dan tidak dapat melakukan reset kata sandi.']);
        }

        try {
            $status = Password::sendResetLink(
                $request->only('email')
            );

            return $status === Password::RESET_LINK_SENT
                ? back()->with('status', 'Tautan reset kata sandi telah dikirim ke email Anda (berlaku 60 menit).')
                : back()->withInput($request->only('email'))
                    ->withErrors(['email' => __($status)]);
        } catch (\Throwable $e) {
            Log::error('SMTP Reset Password Error: ' . $e->getMessage());

            return back()->withInput($request->only('email'))
                ->withErrors([
                    'email' => 'Gagal mengirim email melalui server SMTP. Pastikan konfigurasi SMTP Gmail (App Password) pada file .env sudah benar dan koneksi internet tersedia.',
                ]);
        }
    }
}
