<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\QuizAttempt;
use App\Models\User;
use App\Services\GamificationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function __construct(private readonly GamificationService $gamification) {}

    public function show(Request $request): View
    {
        return $this->renderProfile($request->user(), isOwnProfile: true);
    }

    public function showPublic(Request $request, User $user): View
    {
        $isOwnProfile = $user->id === $request->user()->id;
        abort_unless($user->isStudent() || $isOwnProfile, 404);

        return $this->renderProfile($user, isOwnProfile: $isOwnProfile);
    }

    public function updateAvatar(Request $request): JsonResponse|RedirectResponse
    {
        $validated = $request->validate(
            [
                'avatar' => ['required', 'file', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            ],
            [
                'avatar.required' => 'Pilih foto terlebih dahulu.',
                'avatar.image' => 'File yang diunggah harus berupa gambar.',
                'avatar.mimes' => 'Format foto harus JPG, PNG, atau WebP.',
                'avatar.max' => 'Ukuran foto maksimal 2 MB.',
            ]
        );

        $file = $validated['avatar'];
        $user = $request->user();
        $oldPath = $user->avatar_path;

        $newPath = $file->store('avatars', 'public');
        $user->forceFill(['avatar_path' => $newPath])->save();

        if ($oldPath && $oldPath !== $newPath) {
            Storage::disk('public')->delete($oldPath);
        }

        $message = 'Foto profil berhasil diperbarui!';
        $request->session()->flash('status', $message);

        if ($request->expectsJson()) {
            return response()->json([
                'message' => $message,
                'avatar_url' => $user->avatarUrl(),
            ]);
        }

        return back();
    }

    public function destroyAvatar(Request $request): RedirectResponse
    {
        $user = $request->user();

        if ($user->avatar_path) {
            Storage::disk('public')->delete($user->avatar_path);
            $user->forceFill(['avatar_path' => null])->save();
        }

        return back()->with('status', 'Foto profil dikembalikan ke inisial.');
    }

    private function renderProfile(User $user, bool $isOwnProfile): View
    {
        $finishedAttempts = QuizAttempt::query()
            ->where('user_id', $user->id)
            ->whereIn('status', [
                QuizAttempt::STATUS_COMPLETED,
                QuizAttempt::STATUS_FAILED,
            ])
            ->with('quiz:id,title,slug,difficulty')
            ->latest('completed_at')
            ->latest('updated_at')
            ->get();

        $passedCount = $finishedAttempts->where('is_passed', true)->count();
        $averageScore = $finishedAttempts->isNotEmpty()
            ? (int) round($finishedAttempts->avg('percentage'))
            : 0;

        $leaderboardRank = $user->isStudent()
            ? User::query()
                ->where('role', User::ROLE_STUDENT)
                ->where('xp', '>', $user->xp)
                ->count() + 1
            : null;

        return view('student.profile', [
            'user' => $user,
            'isOwnProfile' => $isOwnProfile,
            'leaderboardRank' => $leaderboardRank,
            'finishedCount' => $finishedAttempts->count(),
            'passedCount' => $passedCount,
            'averageScore' => $averageScore,
            'recentAttempts' => $finishedAttempts->take(5),
            'rankInfo' => $user->rankInfo(),
            'ranks' => User::RANKS,
            'badges' => $this->gamification->getBadgesForUser($user),
            'bookmarksCount' => $isOwnProfile ? $user->bookmarkedQuestions()->count() : 0,
        ]);
    }
}
