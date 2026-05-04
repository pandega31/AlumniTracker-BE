<?php

namespace App\Http\Controllers;

use App\Models\AlumniProfile;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MentorController extends Controller
{
    public function index(Request $request): View
    {
        $mentors = AlumniProfile::query()
            ->with('user')
            ->when($request->string('search')->toString(), function ($query, string $search): void {
                $query->where(function ($builder) use ($search): void {
                    $builder->where('expertise', 'like', "%{$search}%")
                        ->orWhere('company', 'like', "%{$search}%")
                        ->orWhereHas('user', function ($userQuery) use ($search): void {
                            $userQuery->where('name', 'like', "%{$search}%");
                        });
                });
            })
            ->orderBy('company')
            ->paginate(8)
            ->withQueryString();

        return view('mentors.index', compact('mentors'));
    }

    public function show(AlumniProfile $mentor): View
    {
        $mentor->load(['user', 'mentoringSessions.bookings']);

        return view('mentors.show', [
            'mentor' => $mentor,
        ]);
    }
}
