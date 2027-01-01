<?php

use App\Models\Question;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('zombie battle page renders properly for authenticated student', function () {
    $this->seed(DatabaseSeeder::class);
    $siti = User::query()->where('email', 'siti@javora.test')->firstOrFail();

    $this->actingAs($siti)
        ->get(route('zombie-battle.index'))
        ->assertOk()
        ->assertSee('Zombie Battle: Lawan Bug Java!')
        ->assertSee('Mulai Pertarungan!');
});

test('student can win a 5-wave zombie battle and earn kill, combo, and victory xp', function () {
    $this->seed(DatabaseSeeder::class);
    $siti = User::query()->where('email', 'siti@javora.test')->firstOrFail();

    $startRes = $this->actingAs($siti)
        ->postJson(route('zombie-battle.start'), [
            'topic_slug' => 'all',
            'waves' => 5,
        ])
        ->assertOk()
        ->assertJsonPath('battle.total_waves', 5)
        ->assertJsonPath('battle.player_hp', 3);

    $battleId = $startRes->json('battle.battle_id');
    $wave = $startRes->json('wave');
    $seenVariants = [];

    for ($i = 1; $i <= 5; $i++) {
        $seenVariants[] = $wave['zombie']['variant'];

        if ($i === 5) {
            expect($wave['zombie']['variant'])->toBe('stackoverflow')
                ->and($wave['zombie']['is_boss'])->toBeTrue();
        }

        $question = Question::query()->with('options')->findOrFail($wave['question']['id']);
        $correctOption = $question->options->firstWhere('is_correct', true);

        $ansRes = $this->actingAs($siti)
            ->postJson(route('zombie-battle.answer'), [
                'battle_id' => $battleId,
                'question_id' => $question->id,
                'option_id' => $correctOption->id,
            ])
            ->assertOk()
            ->assertJsonPath('is_correct', true);

        $wave = $ansRes->json('next_wave');

        if ($i === 5) {
            $ansRes->assertJsonPath('battle.status', 'victory')
                ->assertJsonPath('battle.zombies_defeated', 5)
                ->assertJsonPath('battle.max_combo', 5)
                ->assertJsonPath('victory_bonus', 25);
        }
    }

    $siti->refresh();
    // 5 kills * 10 XP + 3 critical combo bonuses (waves 3, 4, 5) * 5 XP + 25 victory bonus = 90 XP
    expect($siti->xp)->toBe(90)
        ->and($siti->current_streak)->toBe(1)
        ->and(count(array_unique($seenVariants)))->toBe(5);
});

test('student loses zombie battle when 3 hearts run out', function () {
    $this->seed(DatabaseSeeder::class);
    $siti = User::query()->where('email', 'siti@javora.test')->firstOrFail();

    $startRes = $this->actingAs($siti)
        ->postJson(route('zombie-battle.start'), [
            'topic_slug' => 'all',
            'waves' => 5,
        ])
        ->assertOk();

    $battleId = $startRes->json('battle.battle_id');
    $wave = $startRes->json('wave');

    // Kill wave 1 first (+10 XP)
    $q1 = Question::query()->with('options')->findOrFail($wave['question']['id']);
    $r1 = $this->actingAs($siti)
        ->postJson(route('zombie-battle.answer'), [
            'battle_id' => $battleId,
            'question_id' => $q1->id,
            'option_id' => $q1->options->firstWhere('is_correct', true)->id,
        ])
        ->assertOk()
        ->assertJsonPath('battle.zombies_defeated', 1);

    $wave = $r1->json('next_wave');

    // Miss next 3 waves -> 0 HP -> defeat
    for ($miss = 1; $miss <= 3; $miss++) {
        $q = Question::query()->with('options')->findOrFail($wave['question']['id']);
        $wrongOpt = $q->options->firstWhere('is_correct', false);

        $res = $this->actingAs($siti)
            ->postJson(route('zombie-battle.answer'), [
                'battle_id' => $battleId,
                'question_id' => $q->id,
                'option_id' => $wrongOpt->id,
            ])
            ->assertOk()
            ->assertJsonPath('is_correct', false);

        $wave = $res->json('next_wave');

        if ($miss === 3) {
            $res->assertJsonPath('battle.status', 'defeat')
                ->assertJsonPath('battle.player_hp', 0);
        }
    }

    $siti->refresh();
    expect($siti->xp)->toBe(10);
});
