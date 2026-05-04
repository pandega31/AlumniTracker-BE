<?php

namespace App\Http\Controllers;

use App\Enums\UserRole;
use App\Http\Requests\Mentoring\StoreBookingRequest;
use App\Http\Requests\Mentoring\UpdateBookingStatusRequest;
use App\Models\AlumniProfile;
use App\Models\Booking;
use App\Models\MentoringSession;
use App\Notifications\MentoringBookingCreated;
use App\Notifications\MentoringBookingStatusUpdated;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BookingController extends Controller
{
    public function create(AlumniProfile $mentor): View
    {
        $mentor->load('user');

        $sessions = MentoringSession::query()
            ->where('mentor_id', $mentor->user_id)
            ->whereDate('tanggal', '>=', now()->toDateString())
            ->where('status', 'available')
            ->orderBy('tanggal')
            ->orderBy('jam')
            ->get();

        return view('bookings.create', compact('mentor', 'sessions'));
    }

    public function index(Request $request): View
    {
        $query = Booking::query()->with(['mahasiswa', 'session.mentor']);

        if ($request->user()->role === UserRole::Mahasiswa->value) {
            $query->where('mahasiswa_id', $request->user()->id);
        } elseif ($request->user()->role === UserRole::Alumni->value) {
            $query->whereHas('session', function ($sessionQuery) use ($request): void {
                $sessionQuery->where('mentor_id', $request->user()->id);
            });
        }

        $bookings = $query->latest()->paginate(10);

        return view('bookings.index', compact('bookings'));
    }

    public function storeFromMentor(StoreBookingRequest $request, AlumniProfile $mentor): RedirectResponse
    {
        $session = MentoringSession::query()
            ->whereKey((int) $request->validated()['session_id'])
            ->where('mentor_id', $mentor->user_id)
            ->firstOrFail();

        $booking = Booking::create([
            'mahasiswa_id' => $request->user()->id,
            'session_id' => $session->id,
            'student_note' => $request->validated()['student_note'] ?? null,
            'status' => 'pending',
            'booked_at' => now(),
        ]);

        $session->mentor->notify(new MentoringBookingCreated($booking));

        return redirect()->route('sessions.index')->with('status', 'Permintaan booking berhasil dikirim ke mentor.');
    }

    public function store(StoreBookingRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $booking = Booking::create([
            'mahasiswa_id' => $request->user()->id,
            'session_id' => $validated['session_id'],
            'student_note' => $validated['student_note'] ?? null,
            'status' => 'pending',
            'booked_at' => now(),
        ]);

        $session = MentoringSession::findOrFail($validated['session_id']);
        $session->mentor->notify(new MentoringBookingCreated($booking));

        return redirect()->route('bookings.index')->with('status', 'Booking mentoring berhasil dikirim.');
    }

    public function update(UpdateBookingStatusRequest $request, Booking $booking): RedirectResponse
    {
        abort_unless(
            $request->user()->isAdmin()
            || ($request->user()->isMahasiswa() && $booking->mahasiswa_id === $request->user()->id)
            || ($request->user()->isAlumni() && $booking->session->mentor_id === $request->user()->id),
            403
        );

        $validated = $request->validated();

        $oldStatus = $booking->status;

        $booking->update($validated);

        if ($oldStatus !== $booking->status && ($request->user()->isAlumni() || $request->user()->isAdmin())) {
            $booking->mahasiswa->notify(new MentoringBookingStatusUpdated($booking));
        }

        return redirect()->route('bookings.index')->with('status', 'Status booking diperbarui.');
    }

    public function destroy(Request $request, Booking $booking): RedirectResponse
    {
        abort_unless(
            $request->user()->isAdmin()
            || ($request->user()->isMahasiswa() && $booking->mahasiswa_id === $request->user()->id)
            || ($request->user()->isAlumni() && $booking->session->mentor_id === $request->user()->id),
            403
        );

        $booking->delete();

        return redirect()->route('bookings.index')->with('status', 'Booking dihapus.');
    }
}
