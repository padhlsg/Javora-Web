<?php

use App\Models\Option;
use App\Models\Question;
use App\Models\Quiz;
use App\Models\QuizAnswer;
use App\Models\QuizAttempt;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('guest visiting home is redirected to login', function () {
    $this->get('/')
        ->assertRedirect(route('login'));
});

test('login page renders properly', function () {
    $this->get(route('login'))
        ->assertOk()
        ->assertSee('Selamat Datang Kembali')
        ->assertSee('Javora');
});

test('student login redirects to student dashboard', function () {
    $student = User::factory()->create([
        'email' => 'budi@javora.test',
        'password' => 'rahasia123',
    ]);

    $this->post(route('login.store'), [
        'email' => 'budi@javora.test',
        'password' => 'rahasia123',
    ])
        ->assertRedirect(route('dashboard'));

    $this->assertAuthenticatedAs($student);
});

test('admin login redirects to admin dashboard', function () {
    $admin = User::factory()->admin()->create([
        'email' => 'admin@javora.test',
        'password' => 'rahasia123',
    ]);

    $this->post(route('login.store'), [
        'email' => 'admin@javora.test',
        'password' => 'rahasia123',
    ])
        ->assertRedirect(route('admin.dashboard'));

    $this->assertAuthenticatedAs($admin);
});

test('user cannot login with invalid password', function () {
    User::factory()->create([
        'email' => 'budi@javora.test',
        'password' => 'rahasia123',
    ]);

    $this->from(route('login'))
        ->post(route('login.store'), [
            'email' => 'budi@javora.test',
            'password' => 'salah-password',
        ])
        ->assertRedirect(route('login'))
        ->assertSessionHasErrors('email');

    $this->assertGuest();
});

test('login validates required fields', function () {
    $this->post(route('login.store'), [])
        ->assertSessionHasErrors(['email', 'password']);
});

test('authenticated user can logout', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->post(route('logout'))
        ->assertRedirect(route('login'));

    $this->assertGuest();
});

test('student cannot access admin panel while admin can', function () {
    $student = User::factory()->create();
    $admin = User::factory()->admin()->create(['name' => 'Admin Javora']);

    $this->actingAs($student)
        ->get(route('admin.dashboard'))
        ->assertForbidden();

    $this->actingAs($admin)
        ->get(route('admin.dashboard'))
        ->assertOk()
        ->assertSee('Admin Panel')
        ->assertSee('Admin Javora');
});

test('database seeder populates all six PRD tables cleanly', function () {
    $this->seed(DatabaseSeeder::class);

    expect(User::query()->count())->toBe(3)
        ->and(Quiz::query()->count())->toBe(3)
        ->and(Question::query()->count())->toBe(12)
        ->and(Option::query()->count())->toBe(48)
        ->and(QuizAttempt::query()->count())->toBe(1)
        ->and(QuizAnswer::query()->count())->toBe(5);
});
