<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Question;
use App\Services\GamificationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BookmarkController extends Controller
{
    public function __construct(private readonly GamificationService $gamification)
    {
    }

    public function index(Request $request): View
    {
        $bookmarks = $request->user()
            ->bookmarkedQuestions()
            ->with(['quiz:id,title,slug,difficulty', 'options'])
            ->get();

        return view('student.bookmarks', [
            'bookmarks' => $bookmarks,
        ]);
    }

    public function toggle(Request $request, Question $question): JsonResponse|RedirectResponse
    {
        $user = $request->user();
        $alreadyBookmarked = $user->bookmarkedQuestions()
            ->where('questions.id', $question->id)
            ->exists();

        if ($alreadyBookmarked) {
            $user->bookmarkedQuestions()->detach($question->id);
            $bookmarked = false;
        } else {
            $user->bookmarkedQuestions()->attach($question->id);
            $bookmarked = true;
            $this->gamification->evaluateBadges($user);
        }

        if ($request->expectsJson()) {
            return response()->json([
                'bookmarked' => $bookmarked,
                'bookmarks_count' => $user->bookmarkedQuestions()->count(),
            ]);
        }

        return back()->with(
            'status',
            $bookmarked ? 'Soal disimpan ke Bookmark.' : 'Soal dihapus dari Bookmark.'
        );
    }
}
