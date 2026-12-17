<?php

namespace App\Services;

use App\Models\QuizAttempt;
use App\Models\User;
use App\Models\UserBadge;
use Carbon\Carbon;

class GamificationService
{
    public const PASS_BONUS_XP = 25;

    public const PERFECT_SCORE_BONUS_XP = 25;

    /**
     * Catalog of student achievement badges.
     *
     * @var array<string, array{title: string, description: string, icon: string}>
     */
    public const BADGES = [
        'first_quiz' => [
            'title' => 'Langkah Pertama',
            'description' => 'Selesaikan minimal 1 kuis.',
            'icon' => 'flag',
        ],
        'quiz_passed' => [
            'title' => 'Lulus Uji',
            'description' => 'Lulus minimal 1 kuis di atas nilai KKM.',
            'icon' => 'check',
        ],
        'perfect_score' => [
            'title' => 'Skor Sempurna',
            'description' => 'Raih skor 100% pada sebuah kuis.',
            'icon' => 'star',
        ],
        'streak_3' => [
            'title' => 'Rajin Ngoding',
            'description' => 'Capai 3 hari belajar beruntun.',
            'icon' => 'flame',
        ],
        'streak_7' => [
            'title' => 'Kopi Tanpa Henti',
            'description' => 'Capai 7 hari belajar beruntun.',
            'icon' => 'trophy',
        ],
        'xp_500' => [
            'title' => 'Naik Level!',
            'description' => 'Kumpulkan minimal 500 XP.',
            'icon' => 'bolt',
        ],
        'bookmark_collector' => [
            'title' => 'Catatan Penting',
            'description' => 'Simpan minimal 3 soal ke bookmark.',
            'icon' => 'bookmark',
        ],
    ];

    /**
     * Calculate completion bonus XP for a passed quiz attempt.
     */
    public function calculateCompletionBonusXp(QuizAttempt $attempt): int
    {
        if (! $attempt->is_passed || $attempt->status !== QuizAttempt::STATUS_COMPLETED) {
            return 0;
        }

        $bonus = self::PASS_BONUS_XP;

        if ((float) $attempt->percentage >= 100.0) {
            $bonus += self::PERFECT_SCORE_BONUS_XP;
        }

        return $bonus;
    }

    /**
     * Update the user's daily learning streak based on today's activity.
     */
    public function recordDailyStreak(User $user): void
    {
        $today = Carbon::today();
        $lastDate = $user->last_activity_date?->copy()->startOfDay();

        if ($lastDate && $lastDate->equalTo($today)) {
            return;
        }

        if ($lastDate && $lastDate->equalTo($today->copy()->subDay())) {
            $user->current_streak = $user->current_streak + 1;
        } else {
            $user->current_streak = 1;
        }

        $user->longest_streak = max($user->longest_streak, $user->current_streak);
        $user->last_activity_date = $today->toDateString();
        $user->save();
    }

    /**
     * Evaluate all badge conditions and award any newly unlocked badges.
     *
     * @return list<string> Newly unlocked badge keys
     */
    public function evaluateBadges(User $user): array
    {
        $finishedAttempts = $user->quizAttempts()
            ->whereIn('status', [QuizAttempt::STATUS_COMPLETED, QuizAttempt::STATUS_FAILED])
            ->get();

        $conditions = [
            'first_quiz' => $finishedAttempts->isNotEmpty(),
            'quiz_passed' => $finishedAttempts->where('is_passed', true)->isNotEmpty(),
            'perfect_score' => $finishedAttempts->contains(
                fn (QuizAttempt $attempt) => $attempt->is_passed && (float) $attempt->percentage >= 100.0
            ),
            'streak_3' => $user->longest_streak >= 3,
            'streak_7' => $user->longest_streak >= 7,
            'xp_500' => $user->xp >= 500,
            'bookmark_collector' => $user->bookmarkedQuestions()->count() >= 3,
        ];

        $existingKeys = $user->badges()->pluck('badge_key')->all();
        $newlyUnlocked = [];

        foreach ($conditions as $key => $met) {
            if (! $met || in_array($key, $existingKeys, true)) {
                continue;
            }

            UserBadge::query()->firstOrCreate(
                [
                    'user_id' => $user->id,
                    'badge_key' => $key,
                ],
                [
                    'awarded_at' => now(),
                ]
            );

            $newlyUnlocked[] = $key;
        }

        return $newlyUnlocked;
    }

    /**
     * Return full badge catalog merged with the user's unlock status.
     *
     * @return list<array{key: string, title: string, description: string, icon: string, unlocked: bool, awarded_at: \Illuminate\Support\Carbon|null}>
     */
    public function getBadgesForUser(User $user): array
    {
        $unlocked = $user->badges()->get()->keyBy('badge_key');
        $result = [];

        foreach (self::BADGES as $key => $meta) {
            $badge = $unlocked->get($key);
            $result[] = [
                'key' => $key,
                'title' => $meta['title'],
                'description' => $meta['description'],
                'icon' => $meta['icon'],
                'unlocked' => $badge !== null,
                'awarded_at' => $badge?->awarded_at,
            ];
        }

        return $result;
    }
}
