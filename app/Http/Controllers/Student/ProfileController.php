<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\QuizAttempt;
use App\Services\GamificationService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function __construct(private readonly GamificationService $gamification)
    {
    }

    public function show(Request $request): View
    {
        $user = $request->user();

        $attempts = QuizAttempt::query()
            ->where('user_id', $user->id)
            ->with('quiz')
            ->latest('updated_at')
            ->get();

        $finishedAttempts = $attempts->whereIn('status', [
            QuizAttempt::STATUS_COMPLETED,
            QuizAttempt::STATUS_FAILED,
        ]);

        $passedCount = $finishedAttempts->where('is_passed', true)->count();
        $averageScore = $finishedAttempts->isNotEmpty()
            ? (int) round($finishedAttempts->avg('percentage'))
            : 0;

        $xpInLevel = $user->xp % 500;
        $xpPercent = min(100, (int) round(($xpInLevel / 500) * 100));
        $badges = $this->gamification->getBadgesForUser($user);
        $bookmarksCount = $user->bookmarkedQuestions()->count();

        return view('student.profile', [
            'user' => $user,
            'attempts' => $attempts,
            'finishedCount' => $finishedAttempts->count(),
            'passedCount' => $passedCount,
            'averageScore' => $averageScore,
            'xpInLevel' => $xpInLevel,
            'xpPercent' => $xpPercent,
            'badges' => $badges,
            'bookmarksCount' => $bookmarksCount,
        ]);
    }
}
