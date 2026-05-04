<?php

namespace App\Http\Controllers;

use App\Models\CareerPath;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class CareerPathController extends Controller
{
    public function index(): View
    {
        $careerPaths = CareerPath::query()->with('steps')->latest()->paginate(10);

        return view('career-paths.index', compact('careerPaths'));
    }

    public function show(CareerPath $careerPath): View
    {
        $careerPath->load(['user', 'steps']);

        return view('career-paths.show', compact('careerPath'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
        ]);

        $request->user()->careerPaths()->create($validated);

        return redirect()->route('career-paths.index')->with('status', 'Career path berhasil dibuat.');
    }

    public function update(Request $request, CareerPath $careerPath): RedirectResponse
    {
        abort_unless($careerPath->user_id === $request->user()->id || $request->user()->isAdmin(), 403);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
        ]);

        $careerPath->update($validated);

        return redirect()->route('career-paths.show', $careerPath)->with('status', 'Career path diperbarui.');
    }

    public function destroy(CareerPath $careerPath): RedirectResponse
    {
        abort_unless($careerPath->user_id === Auth::id() || Auth::user()?->role === 'admin', 403);

        $careerPath->delete();

        return redirect()->route('career-paths.index')->with('status', 'Career path dihapus.');
    }
}
