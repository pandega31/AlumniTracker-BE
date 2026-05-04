<?php

use Illuminate\Support\Facades\Broadcast;

Broadcast::channel('chat.{firstUserId}.{secondUserId}', function ($user, int $firstUserId, int $secondUserId): bool {
    return in_array($user->id, [$firstUserId, $secondUserId], true);
});
