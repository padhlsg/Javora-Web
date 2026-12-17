<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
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
        $request->validate(
            [
                'email' => ['required', 'string', 'email'],
            ],
            [
                'email.required' => 'Email wajib diisi.',
                'email.email' => 'Format email tidak valid.',
            ]
        );

        $user = User::query()->where('email', $request->string('email')->toString())->first();

        if (! $user) {
            return back()
                ->withInput($request->only('email'))
                ->withErrors(['email' => 'Email tersebut tidak terdaftar di Javora.']);
        }

        $token = Password::broker()->createToken($user);
        $user->sendPasswordResetNotification($token);

        $redirect = back()->with(
            'status',
            'Link reset password telah dikirim! Silakan periksa email kamu.'
        );

        // Khusus mode lokal dengan mailer log/array agar mudah diuji & didemokan tanpa SMTP
        if (app()->environment('local') && in_array(config('mail.default'), ['log', 'array'], true)) {
            $redirect->with('local_reset_url', route('password.reset', [
                'token' => $token,
                'email' => $user->email,
            ]));
        }

        return $redirect;
    }
}
