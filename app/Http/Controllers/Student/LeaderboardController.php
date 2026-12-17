<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LeaderboardController extends Controller
{
    public function index(Request $request): View
    {
        $currentUser = $request->user();

        $students = User::query()
            ->where('role', User::ROLE_STUDENT)
            ->orderByDesc('xp')
            ->orderByDesc('level')
            ->orderBy('name')
            ->limit(50)
            ->get()
            ->values();

        $ranked = $students->map(function (User $student, int $index) {
            return [
                'rank' => $index + 1,
                'user' => $student,
            ];
        });

        $currentRankEntry = $ranked->first(fn (array $row) => $row['user']->id === $currentUser->id);
        $currentRank = $currentRankEntry
            ? $currentRankEntry['rank']
            : User::query()->where('role', User::ROLE_STUDENT)->where('xp', '>', $currentUser->xp)->count() + 1;

        return view('student.leaderboard', [
            'topThree' => $ranked->take(3),
            'others' => $ranked->slice(3),
            'currentUser' => $currentUser,
            'currentRank' => $currentRank,
        ]);
    }
}
