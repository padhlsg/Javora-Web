<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable([
    'name',
    'email',
    'password',
    'role',
    'xp',
    'level',
    'current_streak',
    'longest_streak',
    'last_activity_date',
])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    public const ROLE_STUDENT = 'student';

    public const ROLE_ADMIN = 'admin';

    /**
     * Progressive Java-themed rank tiers ordered from lowest to highest min XP.
     *
     * @var list<array{tier: int, name: string, min_xp: int}>
     */
    public const RANKS = [
        ['tier' => 1, 'name' => 'Byte Novice', 'min_xp' => 0],
        ['tier' => 2, 'name' => 'Syntax Crafter', 'min_xp' => 200],
        ['tier' => 3, 'name' => 'Class Builder', 'min_xp' => 450],
        ['tier' => 4, 'name' => 'OOP Architect', 'min_xp' => 750],
        ['tier' => 5, 'name' => 'JVM Maestro', 'min_xp' => 1100],
        ['tier' => 6, 'name' => 'Java Grandmaster', 'min_xp' => 1500],
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'xp' => 'integer',
            'level' => 'integer',
            'current_streak' => 'integer',
            'longest_streak' => 'integer',
            'last_activity_date' => 'date',
        ];
    }

    public function isStudent(): bool
    {
        return $this->role === self::ROLE_STUDENT;
    }

    public function isAdmin(): bool
    {
        return $this->role === self::ROLE_ADMIN;
    }

    public function hasRole(string ...$roles): bool
    {
        return in_array($this->role, $roles, true);
    }

    public function avatarUrl(): ?string
    {
        if (! $this->avatar_path) {
            return null;
        }

        return asset('storage/'.ltrim($this->avatar_path, '/'));
    }

    public function avatarInitial(): string
    {
        return strtoupper(mb_substr($this->name, 0, 1));
    }

    public function quizzes(): HasMany
    {
        return $this->hasMany(Quiz::class, 'created_by');
    }

    public function quizAttempts(): HasMany
    {
        return $this->hasMany(QuizAttempt::class);
    }

    public function bookmarkedQuestions(): BelongsToMany
    {
        return $this->belongsToMany(Question::class, 'question_bookmarks')
            ->withTimestamps()
            ->orderByDesc('question_bookmarks.created_at');
    }

    public function badges(): HasMany
    {
        return $this->hasMany(UserBadge::class);
    }

    /**
     * Add XP to the user and recalculate level every 500 XP.
     */
    public function awardXp(int $amount): void
    {
        if ($amount <= 0) {
            return;
        }

        $this->xp += $amount;
        $this->level = intdiv($this->xp, 500) + 1;
        $this->save();
    }

    /**
     * Get the user's current Java-themed rank tier and progress toward the next rank.
     *
     * @return array{
     *     tier: int,
     *     name: string,
     *     min_xp: int,
     *     next_name: string|null,
     *     next_min_xp: int|null,
     *     xp_to_next: int,
     *     progress_percent: int,
     * }
     */
    public function rankInfo(): array
    {
        $xp = max(0, (int) $this->xp);
        $ranks = self::RANKS;
        $currentIndex = 0;

        foreach ($ranks as $index => $rank) {
            if ($xp >= $rank['min_xp']) {
                $currentIndex = $index;
            }
        }

        $current = $ranks[$currentIndex];
        $next = $ranks[$currentIndex + 1] ?? null;

        if (! $next) {
            return [
                'tier' => $current['tier'],
                'name' => $current['name'],
                'min_xp' => $current['min_xp'],
                'next_name' => null,
                'next_min_xp' => null,
                'xp_to_next' => 0,
                'progress_percent' => 100,
            ];
        }

        $span = max(1, $next['min_xp'] - $current['min_xp']);
        $progress = (int) round((($xp - $current['min_xp']) / $span) * 100);

        return [
            'tier' => $current['tier'],
            'name' => $current['name'],
            'min_xp' => $current['min_xp'],
            'next_name' => $next['name'],
            'next_min_xp' => $next['min_xp'],
            'xp_to_next' => max(0, $next['min_xp'] - $xp),
            'progress_percent' => min(100, max(0, $progress)),
        ];
    }

    /**
     * Get the user's current Java rank name.
     */
    public function rankName(): string
    {
        return $this->rankInfo()['name'];
    }
}
