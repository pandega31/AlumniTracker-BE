<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\View\View;

class NotificationController extends Controller
{
    public function index(Request $request): View
    {
        $notifications = $request->user()
            ->systemNotifications()
            ->latest()
            ->paginate(15);

        $groupedNotifications = $this->groupNotifications($notifications);

        return view('notifications.index', [
            'notifications' => $notifications,
            'groupedNotifications' => $groupedNotifications,
        ]);
    }

    public function readAll(Request $request): RedirectResponse
    {
        $request->user()
            ->systemNotifications()
            ->whereNull('read_at')
            ->update(['read_at' => now()]);

        return redirect()->route('notifications.index')->with('status', 'Semua notifikasi sudah ditandai dibaca.');
    }

    private function groupNotifications(LengthAwarePaginator $notifications): Collection
    {
        $today = now()->startOfDay();
        $yesterday = now()->subDay()->startOfDay();
        $weekStart = now()->startOfWeek();

        return collect($notifications->items())
            ->map(function ($notification): array {
                $eventType = data_get($notification->data, 'type')
                    ?? data_get($notification->data, 'event')
                    ?? class_basename((string) $notification->type);

                $meta = match ($eventType) {
                    'mentoring_booking_created' => ['title' => 'Booking Baru', 'icon' => '📅'],
                    'mentoring_booking_status_updated' => ['title' => 'Status Booking', 'icon' => '✅'],
                    'webinar_published' => ['title' => 'Webinar Baru', 'icon' => '🎥'],
                    default => ['title' => 'Notifikasi Sistem', 'icon' => '🔔'],
                };

                return [
                    'model' => $notification,
                    'meta' => $meta,
                ];
            })
            ->groupBy(function (array $item) use ($today, $yesterday, $weekStart): string {
                $createdAt = $item['model']->created_at;

                if ($createdAt && $createdAt->greaterThanOrEqualTo($today)) {
                    return 'Hari Ini';
                }

                if ($createdAt && $createdAt->greaterThanOrEqualTo($yesterday) && $createdAt->lessThan($today)) {
                    return 'Kemarin';
                }

                if ($createdAt && $createdAt->greaterThanOrEqualTo($weekStart)) {
                    return 'Minggu Ini';
                }

                return 'Lebih Lama';
            });
    }
}
