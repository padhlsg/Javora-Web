<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Quiz;
use App\Models\QuizAttempt;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        $quizzes = Quiz::query()
            ->where('is_published', true)
            ->withCount('questions')
            ->with(['attempts' => function ($query) use ($user) {
                $query->where('user_id', $user->id)
                    ->withCount('answers')
                    ->latest('updated_at');
            }])
            ->orderBy('id')
            ->get();

        $activeDraft = null;
        $completedQuizIds = [];

        $quizCards = $quizzes->map(function (Quiz $quiz) use (&$activeDraft, &$completedQuizIds) {
            $draft = $quiz->attempts->firstWhere('status', QuizAttempt::STATUS_DRAFT);
            $finishedAttempts = $quiz->attempts->whereIn('status', [
                QuizAttempt::STATUS_COMPLETED,
                QuizAttempt::STATUS_FAILED,
            ]);
            $bestAttempt = $finishedAttempts->sortByDesc('percentage')->first();

            if ($draft && (! $activeDraft || $draft->updated_at->gt($activeDraft->updated_at))) {
                $draft->setRelation('quiz', $quiz);
                $activeDraft = $draft;
            }

            if ($finishedAttempts->where('status', QuizAttempt::STATUS_COMPLETED)->isNotEmpty()) {
                $completedQuizIds[] = $quiz->id;
            }

            $status = 'Belum Mulai';
            if ($draft) {
                $status = 'Draft';
            } elseif ($bestAttempt) {
                $status = 'Selesai';
            }

            return [
                'quiz' => $quiz,
                'status' => $status,
                'draft' => $draft,
                'best_attempt' => $bestAttempt,
                'answered_in_draft' => $draft ? (int) $draft->answers_count : 0,
            ];
        });

        $finishedAttemptsAll = QuizAttempt::query()
            ->where('user_id', $user->id)
            ->whereIn('status', [QuizAttempt::STATUS_COMPLETED, QuizAttempt::STATUS_FAILED])
            ->get();

        $averageAccuracy = $finishedAttemptsAll->isNotEmpty()
            ? (int) round($finishedAttemptsAll->avg('percentage'))
            : 0;

        $higherXpCount = User::query()
            ->where('role', User::ROLE_STUDENT)
            ->where('xp', '>', $user->xp)
            ->count();

        $currentRank = $higherXpCount + 1;

        $xpInLevel = $user->xp % 500;
        $xpPercent = min(100, (int) round(($xpInLevel / 500) * 100));

        return view('dashboard', [
            'user' => $user,
            'quizCards' => $quizCards,
            'activeDraft' => $activeDraft,
            'completedQuizzesCount' => count(array_unique($completedQuizIds)),
            'totalAttemptsCount' => $finishedAttemptsAll->count(),
            'averageAccuracy' => $averageAccuracy,
            'currentRank' => $currentRank,
            'xpInLevel' => $xpInLevel,
            'xpPercent' => $xpPercent,
        ]);
    }
}
