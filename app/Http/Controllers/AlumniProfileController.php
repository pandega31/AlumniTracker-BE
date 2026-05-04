<?php

namespace App\Http\Controllers;

use App\Models\AlumniProfile;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AlumniProfileController extends Controller
{
    public function edit(Request $request): View
    {
        $profile = AlumniProfile::firstOrCreate([
            'user_id' => $request->user()->id,
        ]);

        return view('profiles.alumni', compact('profile'));
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'company' => ['nullable', 'string', 'max:255'],
            'position' => ['nullable', 'string', 'max:255'],
            'expertise' => ['nullable', 'string', 'max:255'],
            'batch_year' => ['nullable', 'string', 'max:255'],
            'bio' => ['nullable', 'string'],
            'phone' => ['nullable', 'string', 'max:255'],
            'avatar' => ['nullable', 'string', 'max:255'],
            'linkedin_url' => ['nullable', 'url'],
        ]);

        $request->user()->alumniProfile()->updateOrCreate([], $validated);

        return redirect()->route('alumni.profile.edit')->with('status', 'Profil alumni diperbarui.');
    }
}
