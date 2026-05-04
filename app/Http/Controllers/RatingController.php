<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Rating;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class RatingController extends Controller
{
    public function store(Request $request, Booking $booking): RedirectResponse
    {
        abort_unless($booking->mahasiswa_id === $request->user()->id || $request->user()->isAdmin(), 403);

        $validated = $request->validate([
            'score' => ['required', 'integer', 'min:1', 'max:5'],
            'review' => ['nullable', 'string'],
        ]);

        Rating::updateOrCreate([
            'booking_id' => $booking->id,
        ], [
            'mahasiswa_id' => $request->user()->id,
            'mentor_id' => $booking->session->mentor_id,
            ...$validated,
        ]);

        return redirect()->route('bookings.index')->with('status', 'Rating mentor berhasil disimpan.');
    }
}
