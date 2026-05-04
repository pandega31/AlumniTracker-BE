<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SessionController extends Controller
{
    public function index(Request $request): View
    {
        $bookings = Booking::query()
            ->with(['session.mentor'])
            ->where('mahasiswa_id', $request->user()->id)
            ->latest()
            ->get();

        $today = now()->toDateString();

        $upcoming = $bookings->filter(function (Booking $booking) use ($today): bool {
            return in_array($booking->status, ['approved', 'confirmed'], true)
                && optional($booking->session?->tanggal)->toDateString() >= $today;
        });

        $completed = $bookings->where('status', 'completed');
        $cancelled = $bookings->where('status', 'cancelled');

        return view('sessions.index', compact('upcoming', 'completed', 'cancelled'));
    }

    public function show(Request $request, Booking $booking): View
    {
        abort_unless($booking->mahasiswa_id === $request->user()->id, 403);

        $booking->load(['session.mentor', 'rating']);

        return view('sessions.show', compact('booking'));
    }

    public function cancel(Request $request, Booking $booking): RedirectResponse
    {
        abort_unless($booking->mahasiswa_id === $request->user()->id, 403);

        if (in_array($booking->status, ['pending', 'approved', 'confirmed'], true)) {
            $booking->update(['status' => 'cancelled']);
        }

        return redirect()->route('sessions.index')->with('status', 'Sesi berhasil dibatalkan.');
    }

    public function history(Request $request): View
    {
        $bookings = Booking::query()
            ->with(['session.mentor', 'rating'])
            ->where('mahasiswa_id', $request->user()->id)
            ->where('status', 'completed')
            ->latest()
            ->paginate(10);

        return view('sessions.history', compact('bookings'));
    }
}
