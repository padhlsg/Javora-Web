<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'user_id',
    'quiz_id',
    'mode',
    'status',
    'lives_remaining',
    'xp_earned',
    'bonus_xp',
    'score',
    'total_points',
    'percentage',
    'is_passed',
    'started_at',
    'completed_at',
])]
class QuizAttempt extends Model
{
    public const MODE_PRACTICE = 'practice';

    public const MODE_RANKED = 'ranked';

    public const STATUS_DRAFT = 'draft';

    public const STATUS_COMPLETED = 'completed';

    public const STATUS_FAILED = 'failed';

    protected function casts(): array
    {
        return [
            'lives_remaining' => 'integer',
            'xp_earned' => 'integer',
            'bonus_xp' => 'integer',
            'score' => 'integer',
            'total_points' => 'integer',
            'percentage' => 'decimal:2',
            'is_passed' => 'boolean',
            'started_at' => 'datetime',
            'completed_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function quiz(): BelongsTo
    {
        return $this->belongsTo(Quiz::class);
    }

    public function answers(): HasMany
    {
        return $this->hasMany(QuizAnswer::class);
    }

    public function isPractice(): bool
    {
        return $this->mode !== self::MODE_RANKED;
    }

    public function isRanked(): bool
    {
        return $this->mode === self::MODE_RANKED;
    }
}
