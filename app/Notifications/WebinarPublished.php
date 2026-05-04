<?php

namespace App\Notifications;

use App\Models\Webinar;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;

class WebinarPublished extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public Webinar $webinar)
    {
    }

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toDatabase(object $notifiable): array
    {
        return [
            'type' => 'webinar_published',
            'webinar_id' => $this->webinar->id,
            'title' => $this->webinar->title,
            'starts_at' => $this->webinar->starts_at?->toIso8601String(),
            'message' => 'Webinar baru tersedia: ' . $this->webinar->title,
        ];
    }
}
