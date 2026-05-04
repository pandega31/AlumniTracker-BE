<?php

namespace App\Http\Controllers;

use App\Models\MahasiswaProfile;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MahasiswaProfileController extends Controller
{
    public function edit(Request $request): View
    {
        $profile = MahasiswaProfile::firstOrCreate([
            'user_id' => $request->user()->id,
        ]);

        return view('profiles.mahasiswa', compact('profile'));
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nim' => ['nullable', 'string', 'max:255'],
            'study_program' => ['nullable', 'string', 'max:255'],
            'semester' => ['nullable', 'string', 'max:255'],
            'bio' => ['nullable', 'string'],
            'phone' => ['nullable', 'string', 'max:255'],
            'avatar' => ['nullable', 'string', 'max:255'],
            'career_goal' => ['nullable', 'string', 'max:255'],
        ]);

        $request->user()->mahasiswaProfile()->updateOrCreate([], $validated);

        return redirect()->route('mahasiswa.profile.edit')->with('status', 'Profil mahasiswa diperbarui.');
    }
}
