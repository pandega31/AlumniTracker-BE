<?php

namespace App\Http\Controllers\Alumni;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\MentoringSession;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ScheduleController extends Controller
{
    public function index(Request $request): View
    {
        $monthInput = $request->string('month')->toString();
        $month = $monthInput !== ''
            ? Carbon::createFromFormat('Y-m', $monthInput)->startOfMonth()
            : now()->startOfMonth();

        $start = $month->copy()->startOfMonth()->startOfWeek(Carbon::MONDAY);
        $end = $month->copy()->endOfMonth()->endOfWeek(Carbon::SUNDAY);

        $sessions = MentoringSession::query()
            ->where('mentor_id', $request->user()->id)
            ->whereBetween('tanggal', [$start->toDateString(), $end->toDateString()])
            ->orderBy('tanggal')
            ->orderBy('jam')
            ->get()
            ->groupBy(fn (MentoringSession $session): string => Carbon::parse($session->tanggal)->toDateString());

        $bookingCounts = Booking::query()
            ->whereHas('session', fn ($query) => $query->where('mentor_id', $request->user()->id))
            ->whereIn('status', ['approved', 'confirmed', 'completed'])
            ->whereHas('session', fn ($query) => $query->whereBetween('tanggal', [$start->toDateString(), $end->toDateString()]))
            ->with('session:id,tanggal')
            ->get()
            ->groupBy(fn (Booking $booking): string => optional($booking->session?->tanggal)->toDateString())
            ->map->count();

        $days = collect(CarbonPeriod::create($start, $end));

        $upcomingSessions = MentoringSession::query()
            ->where('mentor_id', $request->user()->id)
            ->whereDate('tanggal', '>=', now()->toDateString())
            ->orderBy('tanggal')
            ->orderBy('jam')
            ->limit(8)
            ->get();

        return view('alumni.schedule.index', [
            'month' => $month,
            'days' => $days,
            'sessions' => $sessions,
            'bookingCounts' => $bookingCounts,
            'upcomingSessions' => $upcomingSessions,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'tanggal' => ['required', 'date'],
            'jam' => ['required', 'date_format:H:i'],
            'duration_minutes' => ['nullable', 'integer', 'min:15', 'max:240'],
            'location' => ['nullable', 'string', 'max:255'],
            'status' => ['required', 'in:available,closed'],
            'notes' => ['nullable', 'string'],
        ]);

        $session = MentoringSession::query()
            ->where('mentor_id', $request->user()->id)
            ->whereDate('tanggal', $validated['tanggal'])
            ->whereTime('jam', $validated['jam'])
            ->first();

        if ($session) {
            if ($session->status === 'booked') {
                return back()->withErrors([
                    'status' => 'Slot yang sudah booked tidak bisa diubah dari halaman ini.',
                ]);
            }

            $session->update([
                'status' => $validated['status'],
                'duration_minutes' => $validated['duration_minutes'] ?? $session->duration_minutes,
                'location' => $validated['location'] ?? $session->location,
                'notes' => $validated['notes'] ?? $session->notes,
            ]);
        } else {
            $request->user()->mentoringSessionsHosted()->create([
                'tanggal' => $validated['tanggal'],
                'jam' => $validated['jam'],
                'duration_minutes' => $validated['duration_minutes'] ?? 60,
                'location' => $validated['location'] ?? null,
                'status' => $validated['status'],
                'notes' => $validated['notes'] ?? null,
            ]);
        }

        return back()->with('status', 'Slot mentoring berhasil disimpan.');
    }
}
