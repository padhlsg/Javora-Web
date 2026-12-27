<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Question;
use App\Models\Quiz;
use App\Models\QuizAnswer;
use App\Models\QuizAttempt;
use App\Services\GamificationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class QuizController extends Controller
{
    public function __construct(private readonly GamificationService $gamification) {}

    public function start(Request $request, Quiz $quiz): RedirectResponse
    {
        abort_unless($quiz->is_published, 404);

        $totalPoints = (int) $quiz->questions()->sum('points');
        $questionCount = $quiz->questions()->count();

        if ($questionCount === 0) {
            return redirect()
                ->route('dashboard')
                ->with('status', 'Kuis ini belum memiliki soal.');
        }

        $existingDraft = QuizAttempt::query()
            ->where('user_id', $request->user()->id)
            ->where('quiz_id', $quiz->id)
            ->where('status', QuizAttempt::STATUS_DRAFT)
            ->latest('updated_at')
            ->first();

        if ($existingDraft) {
            return redirect()->route('attempts.play', $existingDraft);
        }

        $attempt = QuizAttempt::query()->create([
            'user_id' => $request->user()->id,
            'quiz_id' => $quiz->id,
            'status' => QuizAttempt::STATUS_DRAFT,
            'lives_remaining' => 3,
            'xp_earned' => 0,
            'score' => 0,
            'total_points' => $totalPoints,
            'percentage' => 0,
            'is_passed' => false,
            'started_at' => now(),
        ]);

        return redirect()->route('attempts.play', $attempt);
    }

    public function play(Request $request, QuizAttempt $attempt): View|RedirectResponse
    {
        abort_unless($attempt->user_id === $request->user()->id, 403);

        if ($attempt->status !== QuizAttempt::STATUS_DRAFT) {
            return redirect()->route('attempts.result', $attempt);
        }

        $attempt->load(['quiz.questions.options', 'answers']);
        $quiz = $attempt->quiz;

        // Cek apakah batas waktu sudah habis
        $remainingSeconds = null;
        if ($quiz->duration_minutes && $attempt->started_at) {
            $elapsed = (int) $attempt->started_at->diffInSeconds(now());
            $remainingSeconds = max(0, ($quiz->duration_minutes * 60) - $elapsed);

            if ($remainingSeconds === 0) {
                $this->finalizeAttempt($attempt);

                return redirect()->route('attempts.result', $attempt);
            }
        }

        $answeredIds = $attempt->answers->pluck('question_id')->all();
        $questions = $quiz->questions;
        $currentQuestion = $questions->first(fn (Question $q) => ! in_array($q->id, $answeredIds, true));

        if (! $currentQuestion || $attempt->lives_remaining <= 0) {
            $this->finalizeAttempt($attempt);

            return redirect()->route('attempts.result', $attempt);
        }

        $currentNumber = count($answeredIds) + 1;
        $totalQuestions = $questions->count();
        $shuffledOptions = $currentQuestion->options->shuffle()->values();
        $isBookmarked = $request->user()
            ->bookmarkedQuestions()
            ->where('questions.id', $currentQuestion->id)
            ->exists();

        return view('student.quizzes.play', [
            'attempt' => $attempt,
            'quiz' => $quiz,
            'question' => $currentQuestion,
            'options' => $shuffledOptions,
            'currentNumber' => $currentNumber,
            'totalQuestions' => $totalQuestions,
            'remainingSeconds' => $remainingSeconds,
            'isBookmarked' => $isBookmarked,
        ]);
    }

    public function answer(Request $request, QuizAttempt $attempt): JsonResponse
    {
        abort_unless($attempt->user_id === $request->user()->id, 403);

        if ($attempt->status !== QuizAttempt::STATUS_DRAFT) {
            return response()->json([
                'finished' => true,
                'next_url' => route('attempts.result', $attempt),
            ]);
        }

        $validated = $request->validate([
            'question_id' => ['required', 'integer', 'exists:questions,id'],
            'option_id' => ['required', 'integer', 'exists:options,id'],
        ]);

        $question = Question::query()
            ->where('id', $validated['question_id'])
            ->where('quiz_id', $attempt->quiz_id)
            ->with('options')
            ->firstOrFail();

        $selectedOption = $question->options->firstWhere('id', (int) $validated['option_id']);
        abort_unless($selectedOption !== null, 422, 'Opsi tidak valid untuk soal ini.');

        $correctOption = $question->options->firstWhere('is_correct', true);
        $user = $request->user();

        $result = DB::transaction(function () use ($attempt, $question, $selectedOption, $user) {
            $existing = QuizAnswer::query()
                ->where('quiz_attempt_id', $attempt->id)
                ->where('question_id', $question->id)
                ->first();

            if (! $existing) {
                $isCorrect = (bool) $selectedOption->is_correct;

                QuizAnswer::query()->create([
                    'quiz_attempt_id' => $attempt->id,
                    'question_id' => $question->id,
                    'option_id' => $selectedOption->id,
                    'is_correct' => $isCorrect,
                ]);

                if ($isCorrect) {
                    $attempt->score += (int) $question->points;
                    $attempt->xp_earned += 10;
                    $user->awardXp(10);
                } else {
                    $attempt->lives_remaining = max(0, $attempt->lives_remaining - 1);
                }

                $this->gamification->recordDailyStreak($user);
            } else {
                $isCorrect = (bool) $existing->is_correct;
            }

            $totalQuestions = $attempt->quiz()->first()->questions()->count();
            $answeredCount = $attempt->answers()->count();

            $isFinished = ($answeredCount >= $totalQuestions) || ($attempt->lives_remaining <= 0);

            if ($isFinished) {
                $this->finalizeAttempt($attempt);
            } else {
                $attempt->save();
            }

            return [
                'is_correct' => $isCorrect,
                'finished' => $isFinished,
            ];
        });

        $user->refresh();
        $attempt->refresh();

        return response()->json([
            'is_correct' => $result['is_correct'],
            'correct_option_id' => $correctOption?->id,
            'correct_option_text' => $correctOption?->option_text,
            'explanation' => $question->explanation ?? 'Tidak ada penjelasan tambahan untuk soal ini.',
            'lives_remaining' => $attempt->lives_remaining,
            'xp_earned' => $attempt->xp_earned,
            'xp_gained' => $result['is_correct'] ? 10 : 0,
            'user_xp' => $user->xp,
            'user_level' => $user->level,
            'user_rank' => $user->rankName(),
            'finished' => $result['finished'],
            'next_url' => $result['finished']
                ? route('attempts.result', $attempt)
                : route('attempts.play', $attempt),
        ]);
    }

    public function saveDraft(Request $request, QuizAttempt $attempt): RedirectResponse
    {
        abort_unless($attempt->user_id === $request->user()->id, 403);

        if ($attempt->status === QuizAttempt::STATUS_DRAFT) {
            $attempt->touch();
        }

        return redirect()
            ->route('dashboard')
            ->with('status', 'Draft kuis tersimpan! Kamu bisa melanjutkannya kapan saja dari Beranda.');
    }

    public function finish(Request $request, QuizAttempt $attempt): RedirectResponse
    {
        abort_unless($attempt->user_id === $request->user()->id, 403);

        if ($attempt->status === QuizAttempt::STATUS_DRAFT) {
            $this->finalizeAttempt($attempt);
        }

        return redirect()->route('attempts.result', $attempt);
    }

    public function result(Request $request, QuizAttempt $attempt): View|RedirectResponse
    {
        $user = $request->user();
        abort_unless($attempt->user_id === $user->id || $user->isAdmin(), 403);

        if ($attempt->status === QuizAttempt::STATUS_DRAFT) {
            return redirect()->route('attempts.play', $attempt);
        }

        $attempt->load(['quiz.questions.options', 'answers.option', 'user']);
        $answersByQuestion = $attempt->answers->keyBy('question_id');
        $bookmarkedIds = $user->bookmarkedQuestions()
            ->pluck('questions.id')
            ->all();

        $newlyUnlockedBadges = collect($request->session()->pull("unlocked_badges_attempt_{$attempt->id}", []))
            ->map(function (string $key): ?array {
                $meta = GamificationService::BADGES[$key] ?? null;

                return $meta ? ['key' => $key, ...$meta] : null;
            })
            ->filter()
            ->values()
            ->all();

        return view('student.quizzes.result', [
            'attempt' => $attempt,
            'quiz' => $attempt->quiz,
            'questions' => $attempt->quiz->questions,
            'answersByQuestion' => $answersByQuestion,
            'bookmarkedIds' => $bookmarkedIds,
            'newlyUnlockedBadges' => $newlyUnlockedBadges,
        ]);
    }

    private function finalizeAttempt(QuizAttempt $attempt): void
    {
        if ($attempt->status !== QuizAttempt::STATUS_DRAFT) {
            return;
        }

        $quiz = $attempt->quiz()->first();
        $totalPoints = max(1, (int) ($attempt->total_points ?: $quiz->questions()->sum('points')));
        $percentage = round(($attempt->score / $totalPoints) * 100, 2);
        $isPassed = $percentage >= (int) $quiz->passing_score;

        $attempt->total_points = $totalPoints;
        $attempt->percentage = $percentage;
        $attempt->is_passed = $isPassed;
        $attempt->status = $attempt->lives_remaining <= 0
            ? QuizAttempt::STATUS_FAILED
            : QuizAttempt::STATUS_COMPLETED;
        $attempt->completed_at = now();

        $bonusXp = $this->gamification->calculateCompletionBonusXp($attempt);
        $attempt->bonus_xp = $bonusXp;
        $attempt->xp_earned += $bonusXp;
        $attempt->save();

        $user = $attempt->user()->first();
        if ($user) {
            $user->awardXp($bonusXp);
            $this->gamification->recordDailyStreak($user);
            $newlyUnlocked = $this->gamification->evaluateBadges($user);

            if ($newlyUnlocked !== [] && request()->hasSession()) {
                request()->session()->put("unlocked_badges_attempt_{$attempt->id}", $newlyUnlocked);
            }
        }
    }
}
