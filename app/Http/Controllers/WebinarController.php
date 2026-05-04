<?php

namespace App\Http\Controllers;

use App\Enums\UserRole;
use App\Http\Requests\Webinar\StoreWebinarRequest;
use App\Http\Requests\Webinar\UpdateWebinarRequest;
use App\Models\User;
use App\Models\Webinar;
use App\Notifications\WebinarPublished;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Str;
use Illuminate\View\View;

class WebinarController extends Controller
{
    public function index(): View
    {
        $baseQuery = Webinar::query()->with(['creator'])->withCount('registrations');

        $featuredLive = (clone $baseQuery)
            ->where('status', 'published')
            ->where('starts_at', '<=', now())
            ->where(function ($query): void {
                $query->whereNull('ends_at')->orWhere('ends_at', '>=', now());
            })
            ->latest('starts_at')
            ->first();

        $upcoming = (clone $baseQuery)
            ->where('status', 'published')
            ->where('starts_at', '>', now())
            ->orderBy('starts_at')
            ->limit(8)
            ->get();

        $recorded = (clone $baseQuery)
            ->where(function ($query): void {
                $query->where('status', 'archived')
                    ->orWhere(function ($q): void {
                        $q->where('status', 'published')
                            ->whereNotNull('ends_at')
                            ->where('ends_at', '<', now());
                    });
            })
            ->latest('starts_at')
            ->limit(8)
            ->get();

        return view('webinars.index', compact('featuredLive', 'upcoming', 'recorded'));
    }

    public function show(Webinar $webinar): View
    {
        $webinar->load(['creator', 'registrations.user']);

        return view('webinars.show', compact('webinar'));
    }

    public function store(StoreWebinarRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $webinar = Webinar::create([
            'created_by' => $request->user()->id,
            'slug' => Str::slug($validated['title']).'-'.Str::random(6),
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

        return redirect()->route('webinars.index')->with('status', 'Webinar berhasil dibuat.');
    }

    public function update(UpdateWebinarRequest $request, Webinar $webinar): RedirectResponse
    {
        $validated = $request->validated();

        $webinar->update($validated);

        return redirect()->route('webinars.show', $webinar)->with('status', 'Webinar diperbarui.');
    }

    public function destroy(Webinar $webinar): RedirectResponse
    {
        $webinar->delete();

        return redirect()->route('webinars.index')->with('status', 'Webinar dihapus.');
    }
}
