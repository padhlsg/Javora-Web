<?php

use App\Models\Quiz;
use App\Models\QuizAttempt;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

uses(RefreshDatabase::class);

test('student dashboard shows published quizzes and hides unpublished draft quizzes', function () {
    $this->seed(DatabaseSeeder::class);
    $siti = User::query()->where('email', 'siti@javora.test')->firstOrFail();

    $this->actingAs($siti)
        ->get(route('dashboard'))
        ->assertOk()
        ->assertSee('Java Dasar: Tipe Data, Variabel & Operator')
        ->assertSee('OOP di Java: Class, Inheritance & Polymorphism')
        ->assertDontSee('Java Collection & Stream API');
});

test('student cannot start an unpublished quiz', function () {
    $this->seed(DatabaseSeeder::class);
    $siti = User::query()->where('email', 'siti@javora.test')->firstOrFail();
    $draftQuiz = Quiz::query()->where('is_published', false)->firstOrFail();

    $this->actingAs($siti)
        ->post(route('quizzes.start', $draftQuiz))
        ->assertNotFound();
});

test('student can complete quiz with instant feedback, XP, level, and review result', function () {
    $this->seed(DatabaseSeeder::class);
    $siti = User::query()->where('email', 'siti@javora.test')->firstOrFail();
    $quiz = Quiz::query()
        ->where('slug', 'oop-java-class-inheritance-polymorphism')
        ->with('questions.options')
        ->firstOrFail();

    // Mulai kuis
    $startResponse = $this->actingAs($siti)->post(route('quizzes.start', $quiz));
    $attempt = QuizAttempt::query()
        ->where('user_id', $siti->id)
        ->where('quiz_id', $quiz->id)
        ->firstOrFail();

    $startResponse->assertRedirect(route('attempts.play', $attempt));

    // Buka halaman soal pertama
    $this->actingAs($siti)
        ->get(route('attempts.play', $attempt))
        ->assertOk()
        ->assertSee('Pertanyaan 1 / 5');

    // Jawab 4 soal benar, 1 soal salah
    foreach ($quiz->questions as $idx => $question) {
        $chosen = $idx === 4
            ? $question->options->firstWhere('is_correct', false)
            : $question->options->firstWhere('is_correct', true);

        $response = $this->actingAs($siti)
            ->postJson(route('attempts.answer', $attempt), [
                'question_id' => $question->id,
                'option_id' => $chosen->id,
            ]);

        $response->assertOk()
            ->assertJsonPath('is_correct', $idx !== 4);
    }

    $attempt->refresh();
    $siti->refresh();

    expect($attempt->status)->toBe(QuizAttempt::STATUS_COMPLETED)
        ->and($attempt->score)->toBe(80)
        ->and($attempt->total_points)->toBe(100)
        ->and((float) $attempt->percentage)->toBe(80.0)
        ->and($attempt->is_passed)->toBeTrue()
        ->and($attempt->lives_remaining)->toBe(2)
        ->and($attempt->bonus_xp)->toBe(25)
        ->and($attempt->xp_earned)->toBe(65)
        ->and($siti->xp)->toBe(65)
        ->and($siti->level)->toBe(1)
        ->and($siti->current_streak)->toBe(1);

    // Halaman hasil & pembahasan tampil
    $this->actingAs($siti)
        ->get(route('attempts.result', $attempt))
        ->assertOk()
        ->assertSee('Lulus Kuis')
        ->assertSee('Pembahasan Soal');
});

test('student can save draft and resume from dashboard', function () {
    $this->seed(DatabaseSeeder::class);
    $siti = User::query()->where('email', 'siti@javora.test')->firstOrFail();
    $quiz = Quiz::query()->where('slug', 'java-dasar-tipe-data-operator')->with('questions.options')->firstOrFail();

    $this->actingAs($siti)->post(route('quizzes.start', $quiz));
    $attempt = QuizAttempt::query()->where('user_id', $siti->id)->firstOrFail();

    // Jawab 1 soal lalu simpan draft & keluar
    $firstQ = $quiz->questions->first();
    $correctOpt = $firstQ->options->firstWhere('is_correct', true);

    $this->actingAs($siti)->postJson(route('attempts.answer', $attempt), [
        'question_id' => $firstQ->id,
        'option_id' => $correctOpt->id,
    ])->assertOk();

    $this->actingAs($siti)
        ->post(route('attempts.save-draft', $attempt))
        ->assertRedirect(route('dashboard'));

    $this->actingAs($siti)
        ->get(route('dashboard'))
        ->assertOk()
        ->assertSee('Lanjutkan Belajar (Draft)');

    // Lanjut kuis langsung ke pertanyaan 2
    $this->actingAs($siti)
        ->get(route('attempts.play', $attempt))
        ->assertOk()
        ->assertSee('Pertanyaan 2 / 5');
});

test('quiz ends when all 3 coffee lives run out', function () {
    $this->seed(DatabaseSeeder::class);
    $siti = User::query()->where('email', 'siti@javora.test')->firstOrFail();
    $quiz = Quiz::query()->where('slug', 'java-dasar-tipe-data-operator')->with('questions.options')->firstOrFail();

    $this->actingAs($siti)->post(route('quizzes.start', $quiz));
    $attempt = QuizAttempt::query()->where('user_id', $siti->id)->firstOrFail();

    foreach ($quiz->questions->take(3) as $idx => $question) {
        $wrongOpt = $question->options->firstWhere('is_correct', false);

        $res = $this->actingAs($siti)->postJson(route('attempts.answer', $attempt), [
            'question_id' => $question->id,
            'option_id' => $wrongOpt->id,
        ])->assertOk();

        if ($idx === 2) {
            $res->assertJsonPath('finished', true)
                ->assertJsonPath('lives_remaining', 0);
        }
    }

    $attempt->refresh();
    expect($attempt->status)->toBe(QuizAttempt::STATUS_FAILED)
        ->and($attempt->lives_remaining)->toBe(0);
});

test('leaderboard and profile pages render properly for student', function () {
    $this->seed(DatabaseSeeder::class);
    $budi = User::query()->where('email', 'budi@javora.test')->firstOrFail();

    $this->actingAs($budi)
        ->get(route('leaderboard'))
        ->assertOk()
        ->assertSee('Papan Peringkat')
        ->assertSee('Budi Santoso')
        ->assertSee('Siti Aminah');

    $this->actingAs($budi)
        ->get(route('profile'))
        ->assertOk()
        ->assertSee('Budi Santoso')
        ->assertSee('Lencana Pencapaian');

    $this->actingAs($budi)
        ->get(route('history.index'))
        ->assertOk()
        ->assertSee('Riwayat Pengerjaan Kuis')
        ->assertSee('Java Dasar: Tipe Data, Variabel & Operator');
});

test('student earns perfect score bonus xp, daily streak, and badges', function () {
    $this->seed(DatabaseSeeder::class);
    $siti = User::query()->where('email', 'siti@javora.test')->firstOrFail();
    $siti->update([
        'current_streak' => 2,
        'longest_streak' => 2,
        'last_activity_date' => now()->subDay()->toDateString(),
    ]);

    $quiz = Quiz::query()
        ->where('slug', 'oop-java-class-inheritance-polymorphism')
        ->with('questions.options')
        ->firstOrFail();

    $this->actingAs($siti)->post(route('quizzes.start', $quiz));
    $attempt = QuizAttempt::query()->where('user_id', $siti->id)->firstOrFail();

    foreach ($quiz->questions as $question) {
        $correct = $question->options->firstWhere('is_correct', true);
        $this->actingAs($siti)->postJson(route('attempts.answer', $attempt), [
            'question_id' => $question->id,
            'option_id' => $correct->id,
        ])->assertOk();
    }

    $attempt->refresh();
    $siti->refresh();

    expect($attempt->percentage)->toBe('100.00')
        ->and($attempt->bonus_xp)->toBe(50)
        ->and($attempt->xp_earned)->toBe(100)
        ->and($siti->xp)->toBe(100)
        ->and($siti->rankName())->toBe('Syntax Crafter')
        ->and($siti->current_streak)->toBe(3)
        ->and($siti->longest_streak)->toBe(3)
        ->and($siti->badges()->pluck('badge_key')->all())
        ->toContain('first_quiz', 'quiz_passed', 'perfect_score', 'streak_3');

    // Toast pencapaian baru tampil sekali pada halaman hasil dan tidak terulang saat refresh
    $this->actingAs($siti)
        ->get(route('attempts.result', $attempt))
        ->assertOk()
        ->assertSee('achievement-toast-root', false)
        ->assertSee('Lencana Baru Terbuka (4)')
        ->assertSee('Langkah Pertama')
        ->assertSee('Skor Sempurna');

    $this->actingAs($siti)
        ->get(route('attempts.result', $attempt))
        ->assertOk()
        ->assertDontSee('achievement-toast-root', false)
        ->assertDontSee('Lencana Baru Terbuka');
});

test('student rank progresses through Java-themed tiers based on XP', function () {
    $student = User::factory()->create(['xp' => 0]);

    expect($student->rankName())->toBe('Byte Novice')
        ->and($student->rankInfo()['next_name'])->toBe('Syntax Crafter');

    $student->xp = 100;
    expect($student->rankName())->toBe('Syntax Crafter');

    $student->xp = 250;
    expect($student->rankName())->toBe('Class Builder');

    $student->xp = 500;
    expect($student->rankName())->toBe('OOP Architect');

    $student->xp = 900;
    expect($student->rankName())->toBe('JVM Maestro');

    $student->xp = 1500;
    expect($student->rankName())->toBe('Java Grandmaster')
        ->and($student->rankInfo()['next_name'])->toBeNull()
        ->and($student->rankInfo()['progress_percent'])->toBe(100);

    $this->actingAs($student)
        ->get(route('dashboard'))
        ->assertOk()
        ->assertSee('Java Grandmaster');

    $this->actingAs($student)
        ->get(route('profile'))
        ->assertOk()
        ->assertSee('Java Grandmaster')
        ->assertSee('Byte Novice');
});

test('student can view another student public profile from leaderboard without seeing private email', function () {
    $this->seed(DatabaseSeeder::class);
    $siti = User::query()->where('email', 'siti@javora.test')->firstOrFail();
    $budi = User::query()->where('email', 'budi@javora.test')->firstOrFail();
    $admin = User::query()->where('email', 'admin@javora.test')->firstOrFail();

    $this->actingAs($siti)
        ->get(route('leaderboard'))
        ->assertOk()
        ->assertSee(route('users.show', $budi), false);

    $this->actingAs($siti)
        ->get(route('users.show', $budi))
        ->assertOk()
        ->assertSee('Budi Santoso')
        ->assertSee('Byte Novice')
        ->assertSee('Lencana Pencapaian')
        ->assertSee('Aktivitas Terbaru')
        ->assertSee('Java Dasar: Tipe Data, Variabel & Operator')
        ->assertDontSee('budi@javora.test')
        ->assertDontSee('Keluar (Logout)');

    $this->actingAs($siti)
        ->get(route('users.show', $admin))
        ->assertNotFound();
});

test('student can upload cropped avatar, see it on leaderboard and public profile, and delete it', function () {
    Storage::fake('public');
    $this->seed(DatabaseSeeder::class);

    $budi = User::query()->where('email', 'budi@javora.test')->firstOrFail();
    $siti = User::query()->where('email', 'siti@javora.test')->firstOrFail();

    $firstImage = UploadedFile::fake()->image('avatar-1.jpg', 512, 512);

    $this->actingAs($budi)
        ->postJson(route('profile.avatar.update'), [
            'avatar' => $firstImage,
        ])
        ->assertOk()
        ->assertJsonStructure(['message', 'avatar_url']);

    $budi->refresh();
    $firstPath = $budi->avatar_path;

    expect($firstPath)->not->toBeNull();
    Storage::disk('public')->assertExists($firstPath);

    // Upload kedua menggantikan & menghapus file avatar lama
    $secondImage = UploadedFile::fake()->image('avatar-2.png', 512, 512);

    $this->actingAs($budi)
        ->postJson(route('profile.avatar.update'), [
            'avatar' => $secondImage,
        ])
        ->assertOk();

    $budi->refresh();
    $secondPath = $budi->avatar_path;

    expect($secondPath)->not->toBe($firstPath);
    Storage::disk('public')->assertMissing($firstPath);
    Storage::disk('public')->assertExists($secondPath);

    $avatarUrl = $budi->avatarUrl();

    // Tampil di profil sendiri, papan peringkat, dan profil publik yang dilihat user lain
    $this->actingAs($budi)->get(route('profile'))->assertOk()->assertSee($avatarUrl, false);
    $this->actingAs($siti)->get(route('leaderboard'))->assertOk()->assertSee($avatarUrl, false);
    $this->actingAs($siti)->get(route('users.show', $budi))->assertOk()->assertSee($avatarUrl, false);

    // Tolak file bukan gambar
    $this->actingAs($budi)
        ->postJson(route('profile.avatar.update'), [
            'avatar' => UploadedFile::fake()->create('hack.php', 10, 'application/x-php'),
        ])
        ->assertUnprocessable();

    // Hapus foto profil mengembalikan ke inisial
    $this->actingAs($budi)
        ->delete(route('profile.avatar.destroy'))
        ->assertRedirect();

    $budi->refresh();
    expect($budi->avatar_path)->toBeNull();
    Storage::disk('public')->assertMissing($secondPath);
});
