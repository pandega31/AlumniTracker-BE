<?php

namespace App\Http\Controllers;

use App\Enums\UserRole;
use App\Models\Booking;
use App\Models\ForumComment;
use App\Models\ForumThread;
use App\Models\Job;
use App\Models\JobApplication;
use App\Models\MentoringSession;
use App\Models\Rating;
use App\Models\User;
use App\Models\Webinar;
use App\Models\WebinarRegistration;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $role = $request->user()->role;
        $view = match ($role) {
            UserRole::Alumni->value => 'dashboards.alumni',
            UserRole::Admin->value => 'dashboards.admin',
            default => 'dashboards.mahasiswa',
        };

        $payload = match ($role) {
            UserRole::Alumni->value => $this->alumniPayload($user),
            UserRole::Admin->value => $this->adminPayload(),
            default => $this->mahasiswaPayload($user),
        };

        return view($view, [
            'user' => $user,
            ...$payload,
        ]);
    }

    private function mahasiswaPayload(User $user): array
    {
        $months = $this->recentMonths();
        $monthLabels = $this->monthLabels($months);
        $windowStart = $months->first()->copy()->startOfMonth();

        $stats = [
            'ratings_given' => Rating::query()->where('mahasiswa_id', $user->id)->count(),
            'active_sessions' => Booking::query()
                ->where('mahasiswa_id', $user->id)
                ->whereIn('status', ['pending', 'approved'])
                ->count(),
            'forum_contributions' => ForumThread::query()->where('user_id', $user->id)->count()
                + ForumComment::query()->where('user_id', $user->id)->count(),
            'job_applications' => JobApplication::query()->where('user_id', $user->id)->count(),
        ];

        $bookingRows = Booking::query()
            ->where('mahasiswa_id', $user->id)
            ->whereBetween('created_at', [$windowStart, now()])
            ->get(['created_at']);

        $webinarRows = WebinarRegistration::query()
            ->where('user_id', $user->id)
            ->whereBetween('created_at', [$windowStart, now()])
            ->get(['created_at']);

        $forumRows = ForumThread::query()
            ->where('user_id', $user->id)
            ->whereBetween('created_at', [$windowStart, now()])
            ->get(['created_at'])
            ->merge(
                ForumComment::query()
                    ->where('user_id', $user->id)
                    ->whereBetween('created_at', [$windowStart, now()])
                    ->get(['created_at'])
            );

        $upcomingBookings = Booking::query()
            ->with(['session.mentor'])
            ->where('mahasiswa_id', $user->id)
            ->whereHas('session', function (Builder $query): void {
                $query->whereDate('tanggal', '>=', now()->toDateString());
            })
            ->latest('booked_at')
            ->take(4)
            ->get();

        $upcomingWebinars = WebinarRegistration::query()
            ->with('webinar')
            ->where('user_id', $user->id)
            ->whereHas('webinar', function (Builder $query): void {
                $query->where('status', 'published')
                    ->where('starts_at', '>=', now());
            })
            ->latest('registered_at')
            ->take(3)
            ->get();

        $recommendedMentors = User::query()
            ->where('role', UserRole::Alumni->value)
            ->withCount('ratingsReceived')
            ->with('alumniProfile')
            ->orderByDesc('ratings_received_count')
            ->take(4)
            ->get();

        $recentActivities = collect()
            ->merge($upcomingBookings->map(function (Booking $booking): array {
                return [
                    'title' => 'Booking sesi dengan ' . ($booking->session?->mentor?->name ?? 'Mentor'),
                    'at' => $booking->created_at,
                    'time' => $booking->created_at?->diffForHumans(),
                ];
            }))
            ->merge($upcomingWebinars->map(function (WebinarRegistration $registration): array {
                return [
                    'title' => 'Terdaftar webinar ' . ($registration->webinar?->title ?? 'Tanpa Judul'),
                    'at' => $registration->created_at,
                    'time' => $registration->created_at?->diffForHumans(),
                ];
            }))
            ->sortByDesc('at')
            ->take(4)
            ->values();

        return [
            'stats' => $stats,
            'monthLabels' => $monthLabels,
            'trend' => [
                'bookings' => $this->monthlyCount($months, $bookingRows),
                'webinars' => $this->monthlyCount($months, $webinarRows),
                'forum' => $this->monthlyCount($months, $forumRows),
            ],
            'upcomingBookings' => $upcomingBookings,
            'upcomingWebinars' => $upcomingWebinars,
            'recommendedMentors' => $recommendedMentors,
            'recentActivities' => $recentActivities,
        ];
    }

    private function alumniPayload(User $user): array
    {
        $months = $this->recentMonths();
        $monthLabels = $this->monthLabels($months);
        $windowStart = $months->first()->copy()->startOfMonth();

        $stats = [
            'completed_sessions' => Booking::query()
                ->whereHas('session', fn (Builder $q): Builder => $q->where('mentor_id', $user->id))
                ->where('status', 'completed')
                ->count(),
            'average_rating' => round((float) Rating::query()->where('mentor_id', $user->id)->avg('score'), 1),
            'new_bookings' => Booking::query()
                ->whereHas('session', fn (Builder $q): Builder => $q->where('mentor_id', $user->id))
                ->where('status', 'pending')
                ->count(),
            'active_jobs' => Job::query()->where('alumni_id', $user->id)->where('is_active', true)->count(),
        ];

        $bookingRows = Booking::query()
            ->whereHas('session', fn (Builder $q): Builder => $q->where('mentor_id', $user->id))
            ->whereBetween('created_at', [$windowStart, now()])
            ->get(['created_at']);

        $ratingRows = Rating::query()
            ->where('mentor_id', $user->id)
            ->whereBetween('created_at', [$windowStart, now()])
            ->get(['created_at']);

        $applicantRows = JobApplication::query()
            ->whereHas('job', fn (Builder $q): Builder => $q->where('alumni_id', $user->id))
            ->whereBetween('created_at', [$windowStart, now()])
            ->get(['created_at']);

        $incomingRequests = Booking::query()
            ->with('mahasiswa')
            ->whereHas('session', fn (Builder $q): Builder => $q->where('mentor_id', $user->id))
            ->where('status', 'pending')
            ->latest('created_at')
            ->take(4)
            ->get();

        $upcomingSessions = MentoringSession::query()
            ->with(['bookings.mahasiswa'])
            ->where('mentor_id', $user->id)
            ->whereDate('tanggal', '>=', now()->toDateString())
            ->orderBy('tanggal')
            ->orderBy('jam')
            ->take(4)
            ->get();

        $activeJobs = Job::query()
            ->where('alumni_id', $user->id)
            ->where('is_active', true)
            ->latest()
            ->take(4)
            ->get();

        return [
            'stats' => $stats,
            'monthLabels' => $monthLabels,
            'trend' => [
                'bookings' => $this->monthlyCount($months, $bookingRows),
                'ratings' => $this->monthlyCount($months, $ratingRows),
                'applicants' => $this->monthlyCount($months, $applicantRows),
            ],
            'incomingRequests' => $incomingRequests,
            'upcomingSessions' => $upcomingSessions,
            'activeJobs' => $activeJobs,
        ];
    }

    private function adminPayload(): array
    {
        return [
            'adminStats' => [
                'users' => User::query()->count(),
                'active_webinars' => Webinar::query()->where('status', 'published')->count(),
                'forum_threads' => ForumThread::query()->count(),
                'pending_bookings' => Booking::query()->where('status', 'pending')->count(),
            ],
        ];
    }

    private function recentMonths(int $count = 6): Collection
    {
        return collect(range($count - 1, 0))
            ->map(fn (int $offset): Carbon => now()->subMonths($offset)->startOfMonth());
    }

    private function monthLabels(Collection $months): array
    {
        return $months
            ->map(fn (Carbon $month): string => $month->translatedFormat('M y'))
            ->values()
            ->all();
    }

    private function monthlyCount(Collection $months, Collection $rows): array
    {
        $counts = $rows
            ->groupBy(fn ($row): string => Carbon::parse($row->created_at)->format('Y-m'))
            ->map(fn (Collection $items): int => $items->count());

        return $months
            ->map(fn (Carbon $month): int => (int) ($counts[$month->format('Y-m')] ?? 0))
            ->values()
            ->all();
    }
}
