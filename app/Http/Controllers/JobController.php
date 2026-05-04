<?php

namespace App\Http\Controllers;

use App\Enums\UserRole;
use App\Http\Requests\Job\StoreJobRequest;
use App\Http\Requests\Job\UpdateJobRequest;
use App\Models\Job;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class JobController extends Controller
{
    public function index(): View
    {
        $jobs = Job::query()->with('alumni')->latest()->paginate(10);
        $myJobs = null;

        if (Auth::user()?->role === UserRole::Alumni->value) {
            $myJobs = Job::query()
                ->with('applications')
                ->where('alumni_id', Auth::id())
                ->latest()
                ->take(5)
                ->get();
        }

        return view('jobs.index', compact('jobs', 'myJobs'));
    }

    public function show(Job $job): View
    {
        $job->load(['alumni', 'applications.applicant']);

        return view('jobs.show', compact('job'));
    }

    public function edit(Job $job): View
    {
        abort_unless($job->alumni_id === Auth::id() || Auth::user()?->role === 'admin', 403);

        return view('jobs.edit', compact('job'));
    }

    public function store(StoreJobRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        Job::create([
            'alumni_id' => $request->user()->id,
            ...$validated,
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()->route('jobs.index')->with('status', 'Lowongan kerja berhasil dipublikasikan.');
    }

    public function update(UpdateJobRequest $request, Job $job): RedirectResponse
    {
        abort_unless($job->alumni_id === $request->user()->id || $request->user()->isAdmin(), 403);

        $validated = $request->validated();

        $job->update([
            ...$validated,
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()->route('jobs.show', $job)->with('status', 'Lowongan kerja diperbarui.');
    }

    public function destroy(Job $job): RedirectResponse
    {
        abort_unless($job->alumni_id === Auth::id() || Auth::user()?->role === 'admin', 403);

        $job->delete();

        return redirect()->route('jobs.index')->with('status', 'Lowongan kerja dihapus.');
    }
}
