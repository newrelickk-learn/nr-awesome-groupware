<?php

namespace App\Domains\NotificationSystem\Services;

use App\Domains\NotificationSystem\Models\Notification;
use Illuminate\Support\Collection;

class NotificationService
{
    public function send(int $userId, string $type, string $title, string $body = '', string $url = '', array $data = []): void
    {
        Notification::create([
            'user_id' => $userId,
            'type'    => $type,
            'title'   => $title,
            'body'    => $body ?: null,
            'url'     => $url ?: null,
            'data'    => $data ?: null,
        ]);
    }

    public function markAsRead(int $notificationId, int $userId): void
    {
        Notification::where('id', $notificationId)
            ->where('user_id', $userId)
            ->update(['read_at' => now()]);
    }

    public function markAllAsRead(int $userId): void
    {
        Notification::where('user_id', $userId)
            ->whereNull('read_at')
            ->update(['read_at' => now()]);
    }

    public function getUnreadCount(int $userId): int
    {
        return Notification::where('user_id', $userId)->unread()->count();
    }

    public function getRecent(int $userId, int $limit = 20): Collection
    {
        return Notification::where('user_id', $userId)
            ->latest()
            ->limit($limit)
            ->get();
    }
}
