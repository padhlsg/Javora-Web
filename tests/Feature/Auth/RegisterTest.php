<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('register page renders properly', function () {
    $this->get(route('register'))
        ->assertOk()
        ->assertSee('Buat Akun Baru')
        ->assertSee('Javora');
});

test('guest can register as student and is redirected to dashboard', function () {
    $this->post(route('register.store'), [
        'name' => 'Rina Kusuma',
        'email' => 'rina@javora.test',
        'password' => 'password123',
        'password_confirmation' => 'password123',
    ])
        ->assertRedirect(route('dashboard'));

    $this->assertAuthenticated();

    $user = User::query()->where('email', 'rina@javora.test')->first();

    expect($user)->not->toBeNull()
        ->and($user->role)->toBe(User::ROLE_STUDENT)
        ->and($user->isStudent())->toBeTrue()
        ->and($user->xp)->toBe(0)
        ->and($user->level)->toBe(1);
});

test('register validates duplicate email and password confirmation', function () {
    User::factory()->create(['email' => 'budi@javora.test']);

    $this->post(route('register.store'), [
        'name' => 'Budi Duplikat',
        'email' => 'budi@javora.test',
        'password' => 'password123',
        'password_confirmation' => 'tidak-cocok',
    ])
        ->assertSessionHasErrors(['email', 'password']);

    $this->assertGuest();
});
