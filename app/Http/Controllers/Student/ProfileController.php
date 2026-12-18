<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\QuizAttempt;
use App\Models\User;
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

        $rankInfo = $user->rankInfo();
        $badges = $this->gamification->getBadgesForUser($user);
        $bookmarksCount = $user->bookmarkedQuestions()->count();

        return view('student.profile', [
            'user' => $user,
            'finishedCount' => $finishedAttempts->count(),
            'passedCount' => $passedCount,
            'averageScore' => $averageScore,
            'rankInfo' => $rankInfo,
            'ranks' => User::RANKS,
            'badges' => $badges,
            'bookmarksCount' => $bookmarksCount,
        ]);
    }
}
