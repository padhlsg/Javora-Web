<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Question;
use App\Models\Quiz;
use App\Models\User;
use App\Services\GamificationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ZombieBattleController extends Controller
{
    private const SESSION_KEY = 'zombie_battle_state';

    private const MAX_HP = 3;

    private const XP_PER_KILL = 10;

    private const COMBO_BONUS_XP = 5;

    private const VICTORY_BONUS_XP = 25;

    /**
     * Regular Java bug-themed zombies (shuffled per battle so every question gets a unique enemy).
     *
     * @var list<array{variant: string, name: string, title: string, accent: string, is_boss: bool}>
     */
    private const ZOMBIE_ROSTER = [
        ['variant' => 'nullpointer', 'name' => 'NullPointer Zombie', 'title' => 'Mayat Hidup Referensi Kosong', 'accent' => '#4ade80', 'is_boss' => false],
        ['variant' => 'infiniteloop', 'name' => 'InfiniteLoop Ghoul', 'title' => 'Hantu Perulangan Tanpa Akhir', 'accent' => '#2dd4bf', 'is_boss' => false],
        ['variant' => 'spaghetti', 'name' => 'SpaghettiCode Walker', 'title' => 'Pejalan Kode Berantakan', 'accent' => '#a3e635', 'is_boss' => false],
        ['variant' => 'memoryleak', 'name' => 'MemoryLeak Brute', 'title' => 'Raksasa Pemakan RAM', 'accent' => '#38bdf8', 'is_boss' => false],
        ['variant' => 'deadlock', 'name' => 'Deadlock Phantom', 'title' => 'Arwah Thread Saling Kunci', 'accent' => '#c084fc', 'is_boss' => false],
        ['variant' => 'classcast', 'name' => 'ClassCast Mutant', 'title' => 'Mutan Konversi Tipe Gagal', 'accent' => '#fbbf24', 'is_boss' => false],
        ['variant' => 'racecondition', 'name' => 'RaceCondition Stalker', 'title' => 'Pemburu Eksekusi Acak', 'accent' => '#fb7185', 'is_boss' => false],
        ['variant' => 'syntaxmummy', 'name' => 'SyntaxError Mummy', 'title' => 'Mumi Kutukan Lupa Titik Koma', 'accent' => '#facc15', 'is_boss' => false],
        ['variant' => 'frostyeti', 'name' => 'FreezeGlitch Yeti', 'title' => 'Monster Es Pembeku Aplikasi', 'accent' => '#7dd3fc', 'is_boss' => false],
        ['variant' => 'gcreaper', 'name' => 'GC Reaper', 'title' => 'Pencabut Objek Tak Terpakai', 'accent' => '#94a3b8', 'is_boss' => false],
    ];

    /**
     * Final wave boss zombie.
     *
     * @var array{variant: string, name: string, title: string, accent: string, is_boss: bool}
     */
    private const BOSS_ZOMBIE = [
        'variant' => 'stackoverflow',
        'name' => 'StackOverflow Boss',
        'title' => 'Raja Tumpukan Memori',
        'accent' => '#f26532',
        'is_boss' => true,
    ];

    public function __construct(private readonly GamificationService $gamification) {}

    public function index(Request $request): View
    {
        $topics = Quiz::query()
            ->where('is_published', true)
            ->where('mode', Quiz::MODE_PRACTICE)
            ->whereHas('questions')
            ->orderBy('id')
            ->get(['id', 'title', 'slug', 'topic', 'difficulty']);

        if ($topics->isEmpty()) {
            $topics = Quiz::query()
                ->where('is_published', true)
                ->whereHas('questions')
                ->orderBy('id')
                ->get(['id', 'title', 'slug', 'topic', 'difficulty']);
        }

        $user = $request->user();

        return view('student.zombie-battle', [
            'topics' => $topics,
            'user' => $user,
            'rankInfo' => $user->rankInfo(),
        ]);
    }

    public function start(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'topic_slug' => ['nullable', 'string', 'max:150'],
            'waves' => ['nullable', 'integer', 'in:5,8'],
        ]);

        $waveCount = (int) ($validated['waves'] ?? 5);
        $topicSlug = $validated['topic_slug'] ?? 'all';

        $quizQuery = Quiz::query()
            ->where('is_published', true)
            ->where('mode', Quiz::MODE_PRACTICE)
            ->whereHas('questions');

        if (! $quizQuery->clone()->exists()) {
            $quizQuery = Quiz::query()
                ->where('is_published', true)
                ->whereHas('questions');
        }

        if ($topicSlug !== 'all' && $topicSlug !== '') {
            $quizQuery->where('slug', $topicSlug);
        }

        $quizIds = $quizQuery->pluck('id');
        abort_if($quizIds->isEmpty(), 404, 'Topik soal tidak ditemukan.');

        $questions = Question::query()
            ->whereIn('quiz_id', $quizIds)
            ->with('options')
            ->inRandomOrder()
            ->limit($waveCount)
            ->get();

        abort_if($questions->isEmpty(), 404, 'Belum ada soal yang tersedia untuk battle.');

        $actualWaves = $questions->count();
        $battleId = (string) Str::uuid();
        $assignedZombies = $this->buildWaveZombies($actualWaves);

        $state = [
            'battle_id' => $battleId,
            'question_ids' => $questions->pluck('id')->all(),
            'zombies' => $assignedZombies,
            'current_index' => 0,
            'total_waves' => $actualWaves,
            'player_hp' => self::MAX_HP,
            'max_hp' => self::MAX_HP,
            'zombies_defeated' => 0,
            'combo' => 0,
            'max_combo' => 0,
            'xp_earned' => 0,
            'status' => 'active',
        ];

        $request->session()->put(self::SESSION_KEY, $state);

        return response()->json([
            'battle' => $this->publicBattleState($state),
            'wave' => $this->formatWavePayload($questions->first(), 1, $actualWaves, $assignedZombies[0]),
        ]);
    }

    public function answer(Request $request): JsonResponse
    {
        $state = $request->session()->get(self::SESSION_KEY);

        if (! is_array($state) || ($state['status'] ?? null) !== 'active') {
            return response()->json(['message' => 'Tidak ada sesi Zombie Battle aktif.'], 422);
        }

        $validated = $request->validate([
            'battle_id' => ['required', 'string'],
            'question_id' => ['required', 'integer'],
            'option_id' => ['nullable', 'integer'],
            'timed_out' => ['nullable', 'boolean'],
        ]);

        abort_unless($validated['battle_id'] === $state['battle_id'], 422, 'Sesi battle tidak cocok.');

        $currentIndex = (int) $state['current_index'];
        $expectedQuestionId = $state['question_ids'][$currentIndex] ?? null;

        abort_unless((int) $validated['question_id'] === (int) $expectedQuestionId, 422, 'Pertanyaan tidak sesuai dengan gelombang aktif.');

        $question = Question::query()->with('options')->findOrFail($expectedQuestionId);
        $correctOption = $question->options->firstWhere('is_correct', true);
        $timedOut = (bool) ($validated['timed_out'] ?? false);

        $isCorrect = false;
        if (! $timedOut && isset($validated['option_id'])) {
            $selectedOption = $question->options->firstWhere('id', (int) $validated['option_id']);
            abort_unless($selectedOption !== null, 422, 'Opsi tidak valid untuk soal ini.');
            $isCorrect = (bool) $selectedOption->is_correct;
        }

        /** @var User $user */
        $user = $request->user();
        $xpGained = 0;
        $isCritical = false;

        if ($isCorrect) {
            $state['combo'] += 1;
            $state['max_combo'] = max($state['max_combo'], $state['combo']);
            $state['zombies_defeated'] += 1;

            $isCritical = $state['combo'] >= 3;
            $xpGained = self::XP_PER_KILL + ($isCritical ? self::COMBO_BONUS_XP : 0);
        } else {
            $state['combo'] = 0;
            $state['player_hp'] = max(0, $state['player_hp'] - 1);
        }

        $state['current_index'] = $currentIndex + 1;
        $isDefeated = $state['player_hp'] <= 0;
        $isVictory = ! $isDefeated && $state['current_index'] >= $state['total_waves'];

        $victoryBonus = 0;
        if ($isVictory && $state['zombies_defeated'] > 0) {
            $victoryBonus = self::VICTORY_BONUS_XP;
            $xpGained += $victoryBonus;
        }

        if ($xpGained > 0) {
            $state['xp_earned'] += $xpGained;
            $user->awardXp($xpGained);
        }

        $this->gamification->recordDailyStreak($user);
        $unlockedKeys = [];
        if ($isVictory || $isDefeated) {
            $state['status'] = $isVictory ? 'victory' : 'defeat';
            $unlockedKeys = $this->gamification->evaluateBadges($user);
        }

        $request->session()->put(self::SESSION_KEY, $state);
        $user->refresh();

        $nextWave = null;
        if ($state['status'] === 'active') {
            $nextIndex = $state['current_index'];
            $nextQuestionId = $state['question_ids'][$nextIndex];
            $nextQuestion = Question::query()->with('options')->findOrFail($nextQuestionId);
            $nextZombie = $state['zombies'][$nextIndex] ?? $this->zombieForWave($nextIndex + 1, $state['total_waves']);
            $nextWave = $this->formatWavePayload($nextQuestion, $nextIndex + 1, $state['total_waves'], $nextZombie);
        }

        $newlyUnlockedBadges = collect($unlockedKeys)
            ->map(function (string $key): ?array {
                $meta = GamificationService::BADGES[$key] ?? null;

                return $meta ? ['key' => $key, ...$meta] : null;
            })
            ->filter()
            ->values()
            ->all();

        return response()->json([
            'is_correct' => $isCorrect,
            'timed_out' => $timedOut,
            'is_critical' => $isCritical,
            'damage_dealt' => $isCorrect ? ($isCritical ? 150 : 100) : 0,
            'xp_gained' => $xpGained,
            'victory_bonus' => $victoryBonus,
            'correct_option_id' => $correctOption?->id,
            'correct_option_text' => $correctOption?->option_text,
            'explanation' => $question->explanation ?? 'Tidak ada penjelasan tambahan untuk soal ini.',
            'battle' => $this->publicBattleState($state),
            'next_wave' => $nextWave,
            'user_xp' => $user->xp,
            'rank_info' => $user->rankInfo(),
            'newly_unlocked_badges' => $newlyUnlockedBadges,
        ]);
    }

    /**
     * @param  array<string, mixed>  $state
     * @return array<string, mixed>
     */
    private function publicBattleState(array $state): array
    {
        return [
            'battle_id' => $state['battle_id'],
            'current_wave' => min($state['total_waves'], $state['current_index'] + 1),
            'total_waves' => $state['total_waves'],
            'player_hp' => $state['player_hp'],
            'max_hp' => $state['max_hp'],
            'zombies_defeated' => $state['zombies_defeated'],
            'combo' => $state['combo'],
            'max_combo' => $state['max_combo'],
            'xp_earned' => $state['xp_earned'],
            'status' => $state['status'],
        ];
    }

    /**
     * @param  array{variant: string, name: string, title: string, accent: string, is_boss: bool, hp: int}|null  $zombie
     * @return array<string, mixed>
     */
    private function formatWavePayload(Question $question, int $waveNumber, int $totalWaves, ?array $zombie = null): array
    {
        $zombie = $zombie ?? $this->zombieForWave($waveNumber, $totalWaves);

        return [
            'wave_number' => $waveNumber,
            'total_waves' => $totalWaves,
            'zombie' => $zombie,
            'question' => [
                'id' => $question->id,
                'question_text' => $question->question_text,
                'code_snippet' => $question->code_snippet,
                'options' => $question->options->shuffle()->values()->map(fn ($opt) => [
                    'id' => $opt->id,
                    'option_text' => $opt->option_text,
                ])->all(),
            ],
        ];
    }

    /**
     * Build a non-repeating shuffled zombie lineup for every question in the battle.
     *
     * @return list<array{variant: string, name: string, title: string, accent: string, is_boss: bool, hp: int}>
     */
    private function buildWaveZombies(int $totalWaves): array
    {
        $pool = self::ZOMBIE_ROSTER;
        shuffle($pool);

        $lineup = [];
        for ($i = 0; $i < max(0, $totalWaves - 1); $i++) {
            $chosen = $pool[$i % count($pool)];
            $lineup[] = [...$chosen, 'hp' => 100];
        }

        $lineup[] = [...self::BOSS_ZOMBIE, 'hp' => 100];

        return $lineup;
    }

    /**
     * @return array{variant: string, name: string, title: string, accent: string, is_boss: bool, hp: int}
     */
    private function zombieForWave(int $waveNumber, int $totalWaves): array
    {
        if ($waveNumber >= $totalWaves) {
            return [...self::BOSS_ZOMBIE, 'hp' => 100];
        }

        $index = ($waveNumber - 1) % count(self::ZOMBIE_ROSTER);

        return [...self::ZOMBIE_ROSTER[$index], 'hp' => 100];
    }
}
