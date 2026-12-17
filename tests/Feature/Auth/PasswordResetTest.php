<?php

use App\Models\User;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;

uses(RefreshDatabase::class);

test('forgot password screen can be rendered', function () {
    $this->get(route('password.request'))
        ->assertOk()
        ->assertSee('Lupa Password?');
});

test('reset password link is sent and user can reset password with valid token', function () {
    Notification::fake();

    $user = User::factory()->create([
        'email' => 'budi@javora.test',
        'password' => 'password-lama',
    ]);

    $this->post(route('password.email'), [
        'email' => 'budi@javora.test',
    ])->assertSessionHas('status');

    Notification::assertSentTo($user, ResetPassword::class, function (ResetPassword $notification) use ($user) {
        $this->get(route('password.reset', ['token' => $notification->token, 'email' => $user->email]))
            ->assertOk()
            ->assertSee('Buat Password Baru');

        $this->post(route('password.update'), [
            'token' => $notification->token,
            'email' => $user->email,
            'password' => 'password-baru-123',
            'password_confirmation' => 'password-baru-123',
        ])
            ->assertRedirect(route('login'))
            ->assertSessionHas('status');

        return true;
    });

    $user->refresh();
    expect(Hash::check('password-baru-123', $user->password))->toBeTrue();
});

test('forgot password shows error for unregistered email', function () {
    $this->post(route('password.email'), [
        'email' => 'tidak-ada@javora.test',
    ])->assertSessionHasErrors('email');
});

test('reset password fails with invalid token', function () {
    $user = User::factory()->create(['email' => 'budi@javora.test']);

    $this->post(route('password.update'), [
        'token' => 'token-palsu',
        'email' => $user->email,
        'password' => 'password-baru-123',
        'password_confirmation' => 'password-baru-123',
    ])->assertSessionHasErrors('email');
});
