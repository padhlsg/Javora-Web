<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\QuizAttempt;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HistoryController extends Controller
{
    public function index(Request $request): View
    {
        $attempts = QuizAttempt::query()
            ->where('user_id', $request->user()->id)
            ->with('quiz')
            ->latest('updated_at')
            ->get();

        return view('student.history', [
            'attempts' => $attempts,
        ]);
    }
}
