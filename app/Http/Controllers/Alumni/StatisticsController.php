<?php

namespace App\Http\Controllers\Alumni;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Job;
use App\Models\Rating;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\View\View;

class StatisticsController extends Controller
{
    public function index(Request $request): View
    {
        $period = $request->string('period')->toString();
        $period = in_array($period, ['month', '3m', '1y'], true) ? $period : 'month';

        $now = now();
        $startDate = match ($period) {
            '3m' => $now->copy()->subMonthsNoOverflow(2)->startOfMonth(),
            '1y' => $now->copy()->subMonthsNoOverflow(11)->startOfMonth(),
            default => $now->copy()->startOfMonth(),
        };

        $mentorId = $request->user()->id;

        $bookings = Booking::query()
            ->with(['session', 'mahasiswa'])
            ->whereHas('session', function ($query) use ($mentorId, $startDate, $now): void {
                $query->where('mentor_id', $mentorId)
                    ->whereBetween('tanggal', [$startDate->toDateString(), $now->toDateString()]);
            })
            ->get();

        $completedBookings = $bookings->where('status', 'completed');
        $activeBookings = $bookings->whereIn('status', ['approved', 'confirmed', 'completed']);

        $sessionsCompleted = $completedBookings->count();
        $totalMentee = $activeBookings->pluck('mahasiswa_id')->unique()->count();

        $totalHours = round(
            $completedBookings
                ->sum(fn (Booking $booking): int => (int) ($booking->session->duration_minutes ?? 0)) / 60,
            1
        );

        $ratings = Rating::query()
            ->where('mentor_id', $mentorId)
            ->whereBetween('created_at', [$startDate->copy()->startOfDay(), $now->copy()->endOfDay()])
            ->get();

        $avgRating = round((float) $ratings->avg('score'), 2);

        $referralSuccess = Job::query()
            ->where('alumni_id', $mentorId)
            ->whereBetween('created_at', [$startDate->copy()->startOfDay(), $now->copy()->endOfDay()])
            ->whereHas('applications', function ($query): void {
                $query->where('status', 'accepted');
            })
            ->count();

        $monthLabels = collect(CarbonPeriod::create($startDate->copy()->startOfMonth(), '1 month', $now->copy()->startOfMonth()))
            ->map(fn (Carbon $date): string => $date->format('Y-m'));

        $completedPerMonth = $completedBookings
            ->groupBy(fn (Booking $booking): string => Carbon::parse($booking->session->tanggal)->format('Y-m'))
            ->map->count();

        $sessionsByMonth = $monthLabels->map(function (string $label) use ($completedPerMonth): array {
            return [
                'label' => Carbon::createFromFormat('Y-m', $label)->translatedFormat('M Y'),
                'count' => (int) ($completedPerMonth[$label] ?? 0),
            ];
        });

        $ratingDistribution = collect(range(1, 5))
            ->mapWithKeys(fn (int $star): array => [$star => 0])
            ->merge(
                $ratings->groupBy('score')->map->count()->mapWithKeys(fn ($count, $star): array => [(int) $star => (int) $count])
            )
            ->sortKeys();

        $maxMenteeSession = max(1, (int) $activeBookings->groupBy('mahasiswa_id')->map->count()->max());

        $activeMentees = $activeBookings
            ->groupBy('mahasiswa_id')
            ->map(function (Collection $items, int $mahasiswaId) use ($maxMenteeSession): array {
                /** @var Booking $first */
                $first = $items->first();
                $count = $items->count();

                return [
                    'name' => $first?->mahasiswa?->name ?? ('User #' . $mahasiswaId),
                    'session_count' => $count,
                    'progress' => (int) round(($count / $maxMenteeSession) * 100),
                ];
            })
            ->sortByDesc('session_count')
            ->take(6)
            ->values();

        return view('alumni.statistics.index', [
            'period' => $period,
            'sessionsCompleted' => $sessionsCompleted,
            'totalMentee' => $totalMentee,
            'totalHours' => $totalHours,
            'avgRating' => $avgRating,
            'referralSuccess' => $referralSuccess,
            'sessionsByMonth' => $sessionsByMonth,
            'ratingDistribution' => $ratingDistribution,
            'activeMentees' => $activeMentees,
        ]);
    }
}
