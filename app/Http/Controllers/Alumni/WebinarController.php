<?php

namespace App\Http\Controllers\Alumni;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Http\Requests\Webinar\StoreWebinarRequest;
use App\Models\User;
use App\Models\Webinar;
use App\Notifications\WebinarPublished;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Str;
use Illuminate\View\View;

class WebinarController extends Controller
{
    public function create(): View
    {
        return view('alumni.webinars.create');
    }

    public function store(StoreWebinarRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $webinar = Webinar::create([
            'created_by' => $request->user()->id,
            'slug' => Str::slug($validated['title']) . '-' . Str::random(6),
            ...$validated,
        ]);

        if ($webinar->status === 'published') {
            User::query()
                ->where('role', UserRole::Mahasiswa->value)
                ->chunkById(100, function ($users) use ($webinar): void {
                    foreach ($users as $user) {
                        if ($user instanceof User) {
                            $user->notify(new WebinarPublished($webinar));
                        }
                    }
                });
        }

        return redirect()->route('webinars.index')->with('status', 'Webinar berhasil dipublikasikan.');
    }
}
