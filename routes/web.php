<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\NewPasswordController;
use App\Http\Controllers\Auth\PasswordResetLinkController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Student\DashboardController;
use App\Http\Controllers\Student\HistoryController;
use App\Http\Controllers\Student\LeaderboardController;
use App\Http\Controllers\Student\ProfileController;
use App\Http\Controllers\Student\QuizController;
use App\Http\Controllers\Student\ZombieBattleController;
use App\Models\Question;
use App\Models\Quiz;
use App\Models\QuizAttempt;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    if (! Auth::check()) {
        return redirect()->route('login');
    }

    return Auth::user()->isAdmin()
        ? redirect()->route('admin.dashboard')
        : redirect()->route('dashboard');
})->name('home');

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store'])->name('login.store');

    Route::get('/register', [RegisterController::class, 'create'])->name('register');
    Route::post('/register', [RegisterController::class, 'store'])->name('register.store');

    Route::get('/forgot-password', [PasswordResetLinkController::class, 'create'])->name('password.request');
    Route::post('/forgot-password', [PasswordResetLinkController::class, 'store'])->name('password.email');

    Route::get('/reset-password/{token}', [NewPasswordController::class, 'create'])->name('password.reset');
    Route::post('/reset-password', [NewPasswordController::class, 'store'])->name('password.update');
});

Route::middleware('auth')->group(function () {
    // Aktor Student
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/leaderboard', [LeaderboardController::class, 'index'])->name('leaderboard');
    Route::get('/history', [HistoryController::class, 'index'])->name('history.index');
    Route::get('/profile', [ProfileController::class, 'show'])->name('profile');
    Route::post('/profile/avatar', [ProfileController::class, 'updateAvatar'])
        ->middleware('throttle:20,1')
        ->name('profile.avatar.update');
    Route::delete('/profile/avatar', [ProfileController::class, 'destroyAvatar'])
        ->middleware('throttle:20,1')
        ->name('profile.avatar.destroy');
    Route::get('/users/{user}', [ProfileController::class, 'showPublic'])->name('users.show');

    Route::post('/quizzes/{quiz:slug}/start', [QuizController::class, 'start'])->name('quizzes.start');
    Route::get('/attempts/{attempt}', [QuizController::class, 'play'])->name('attempts.play');
    Route::post('/attempts/{attempt}/answer', [QuizController::class, 'answer'])->name('attempts.answer');
    Route::post('/attempts/{attempt}/save-draft', [QuizController::class, 'saveDraft'])->name('attempts.save-draft');
    Route::post('/attempts/{attempt}/finish', [QuizController::class, 'finish'])->name('attempts.finish');
    Route::get('/attempts/{attempt}/result', [QuizController::class, 'result'])->name('attempts.result');

    Route::get('/zombie-battle', [ZombieBattleController::class, 'index'])->name('zombie-battle.index');
    Route::post('/zombie-battle/start', [ZombieBattleController::class, 'start'])->name('zombie-battle.start');
    Route::post('/zombie-battle/answer', [ZombieBattleController::class, 'answer'])->name('zombie-battle.answer');

    // Aktor Admin
    Route::middleware('role:admin')
        ->prefix('admin')
        ->name('admin.')
        ->group(function () {
            Route::get('/', function () {
                return view('admin.dashboard', [
                    'quizzesCount' => Quiz::query()->count(),
                    'questionsCount' => Question::query()->count(),
                    'studentsCount' => User::query()->where('role', User::ROLE_STUDENT)->count(),
                    'attemptsCount' => QuizAttempt::query()->count(),
                ]);
            })->name('dashboard');
        });

    Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');
});
