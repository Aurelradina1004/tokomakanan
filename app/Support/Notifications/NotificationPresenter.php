<?php

namespace App\Support\Notifications;

use Illuminate\Notifications\DatabaseNotification;
use Illuminate\Support\Str;

class NotificationPresenter
{
    /**
     * Transform a notification instance into a simple array.
     */
    public static function present(DatabaseNotification $notification): array
    {
        $data = $notification->data ?? [];
        $title = $data['title'] ?? Str::headline(class_basename($notification->type));

        return [
            'id' => $notification->id,
            'title' => $title,
            'message' => $data['message'] ?? ($data['excerpt'] ?? null),
            'timestamp' => optional($notification->created_at)->diffForHumans(),
            'read' => $notification->read_at !== null,
            'url' => $data['url'] ?? null,
            'initials' => Str::upper(Str::substr($title, 0, 2)),
        ];
    }

    /**
     * Present a collection/array of notifications.
     *
     * @param  iterable<DatabaseNotification>  $notifications
     * @return array<int, array<string, mixed>>
     */
    public static function presentCollection(iterable $notifications): array
    {
        return collect($notifications)
            ->map(fn (DatabaseNotification $notification) => self::present($notification))
            ->values()
            ->all();
    }
}
