<?php

namespace App\Notifications;

use App\Models\Booking;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;

class MentoringBookingStatusUpdated extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public Booking $booking)
    {
    }

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toDatabase(object $notifiable): array
    {
        return [
            'type' => 'mentoring_booking_status_updated',
            'booking_id' => $this->booking->id,
            'session_id' => $this->booking->session_id,
            'status' => $this->booking->status,
            'message' => 'Status booking mentoring Anda diperbarui menjadi ' . $this->booking->status . '.',
        ];
    }
}
