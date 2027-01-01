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

        $topicGroups = $quizzes->groupBy(fn (Quiz $quiz) => $quiz->topic ?: $quiz->title);

        $topicCards = $topicGroups->map(function ($group, string $topicName) use (&$activeDraft, &$completedQuizIds) {
            $practiceQuiz = $group->firstWhere('mode', Quiz::MODE_PRACTICE);
            $rankedQuiz = $group->firstWhere('mode', Quiz::MODE_RANKED);
            $primary = $practiceQuiz ?? $rankedQuiz ?? $group->first();

            $buildSlot = function (?Quiz $quiz) use (&$activeDraft, &$completedQuizIds): ?array {
                if (! $quiz) {
                    return null;
                }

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

                return [
                    'quiz' => $quiz,
                    'draft' => $draft,
                    'best_attempt' => $bestAttempt,
                    'answered_in_draft' => $draft ? (int) $draft->answers_count : 0,
                ];
            };

            return [
                'topic' => $topicName,
                'description' => $primary?->description,
                'difficulty' => $primary?->difficulty ?? 'beginner',
                'practice' => $buildSlot($practiceQuiz),
                'ranked' => $buildSlot($rankedQuiz),
            ];
        })->values();

        $finishedAttemptsAll = QuizAttempt::query()
            ->where('user_id', $user->id)
            ->whereIn('status', [QuizAttempt::STATUS_COMPLETED, QuizAttempt::STATUS_FAILED])
            ->get();

        $rankedFinishedAttempts = $finishedAttemptsAll->where('mode', QuizAttempt::MODE_RANKED);
        $accuracySource = $rankedFinishedAttempts->isNotEmpty() ? $rankedFinishedAttempts : $finishedAttemptsAll;

        $averageAccuracy = $accuracySource->isNotEmpty()
            ? (int) round($accuracySource->avg('percentage'))
            : 0;

        $higherXpCount = User::query()
            ->where('role', User::ROLE_STUDENT)
            ->where('xp', '>', $user->xp)
            ->count();

        $currentRank = $higherXpCount + 1;

        return view('dashboard', [
            'user' => $user,
            'topicCards' => $topicCards,
            'activeDraft' => $activeDraft,
            'completedQuizzesCount' => count(array_unique($completedQuizIds)),
            'totalAttemptsCount' => $finishedAttemptsAll->count(),
            'averageAccuracy' => $averageAccuracy,
            'currentRank' => $currentRank,
            'rankInfo' => $user->rankInfo(),
        ]);
    }
}
