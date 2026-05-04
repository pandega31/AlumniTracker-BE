<?php

namespace App\Http\Controllers;

use App\Models\Job;
use App\Models\JobApplication;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class JobApplicationController extends Controller
{
    public function store(Request $request, Job $job): RedirectResponse
    {
        $validated = $request->validate([
            'cover_letter' => ['nullable', 'string'],
            'resume_path' => ['nullable', 'string', 'max:255'],
        ]);

        $job->applications()->firstOrCreate(
            ['user_id' => $request->user()->id],
            [
                'cover_letter' => $validated['cover_letter'] ?? null,
                'resume_path' => $validated['resume_path'] ?? null,
                'status' => 'submitted',
            ]
        );

        return redirect()->route('jobs.show', $job)->with('status', 'Lamaran kerja dikirim.');
    }

    public function destroy(JobApplication $jobApplication): RedirectResponse
    {
        abort_unless($jobApplication->user_id === Auth::id() || Auth::user()?->role === 'admin', 403);

        $job = $jobApplication->job;
        $jobApplication->delete();

        return redirect()->route('jobs.show', $job)->with('status', 'Lamaran kerja dibatalkan.');
    }
}
