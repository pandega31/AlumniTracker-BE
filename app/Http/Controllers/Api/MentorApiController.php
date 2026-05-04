<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\AlumniProfile;
use Illuminate\Http\Request;

class MentorApiController extends Controller
{
    public function index()
    {
        return response()->json(AlumniProfile::with('user')->paginate(20));
    }

    public function show(AlumniProfile $mentor)
    {
        $mentor->load(['user', 'mentoringSessions.bookings']);

        return response()->json($mentor);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'company' => 'nullable|string|max:255',
            'position' => 'nullable|string|max:255',
            'expertise' => 'nullable|string|max:1024',
            'batch_year' => 'nullable|string|max:255',
            'bio' => 'nullable|string',
        ]);

        $profile = AlumniProfile::query()->updateOrCreate(
            ['user_id' => $request->user()->id],
            $data
        );

        return response()->json($profile, 201);
    }
}
