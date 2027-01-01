<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'title',
    'slug',
    'topic',
    'mode',
    'description',
    'difficulty',
    'duration_minutes',
    'passing_score',
    'is_published',
    'created_by',
])]
class Quiz extends Model
{
    public const MODE_PRACTICE = 'practice';

    public const MODE_RANKED = 'ranked';

    protected function casts(): array
    {
        return [
            'duration_minutes' => 'integer',
            'passing_score' => 'integer',
            'is_published' => 'boolean',
        ];
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function questions(): HasMany
    {
        return $this->hasMany(Question::class)->orderBy('order');
    }

    public function attempts(): HasMany
    {
        return $this->hasMany(QuizAttempt::class);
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
