<?php

namespace App\Http\Controllers;

use App\Enums\UserRole;
use App\Http\Requests\Mentoring\StoreMentoringSessionRequest;
use App\Http\Requests\Mentoring\UpdateMentoringSessionRequest;
use App\Models\MentoringSession;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class MentoringSessionController extends Controller
{
    public function index(Request $request): View
    {
        $query = MentoringSession::query()->with('mentor');

        if ($request->user()->role === UserRole::Alumni->value) {
            $query->where('mentor_id', $request->user()->id);
        }

        $sessions = $query->orderByDesc('tanggal')->orderBy('jam')->paginate(10);

        return view('mentoring-sessions.index', compact('sessions'));
    }

    public function store(StoreMentoringSessionRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $request->user()->mentoringSessionsHosted()->create($validated);

        return redirect()->route('mentoring-sessions.index')->with('status', 'Sesi mentoring berhasil dibuat.');
    }

    public function update(UpdateMentoringSessionRequest $request, MentoringSession $mentoringSession): RedirectResponse
    {
        abort_unless($mentoringSession->mentor_id === $request->user()->id || $request->user()->isAdmin(), 403);

        $validated = $request->validated();

        $mentoringSession->update($validated);

        return redirect()->route('mentoring-sessions.index')->with('status', 'Sesi mentoring diperbarui.');
    }

    public function destroy(MentoringSession $mentoringSession): RedirectResponse
    {
        abort_unless($mentoringSession->mentor_id === Auth::id() || Auth::user()?->role === 'admin', 403);

        $mentoringSession->delete();

        return redirect()->route('mentoring-sessions.index')->with('status', 'Sesi mentoring dihapus.');
    }
}
