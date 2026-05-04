<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

class GamificationController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        $sessionsCompleted = $user->bookingsAsMahasiswa()->where('status', 'completed')->count();
        $forumPosts = $user->forumThreads()->count();
        $webinarsJoined = $user->webinarRegistrations()->count();

        $xp = ($sessionsCompleted * 50) + ($forumPosts * 20) + ($webinarsJoined * 25);
        $level = max(1, (int) floor($xp / 200) + 1);

        return view('gamification.index', compact('sessionsCompleted', 'forumPosts', 'webinarsJoined', 'xp', 'level'));
    }
}
