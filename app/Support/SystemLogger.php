<?php

namespace App\Support;

use App\Models\SystemLog;
use App\Models\User;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class SystemLogger
{
    /**
     * @param array<string, mixed> $options
     */
    public static function info(string $action, array $options = []): SystemLog
    {
        return self::log('info', $action, $options);
    }

    /**
     * @param array<string, mixed> $options
     */
    public static function warning(string $action, array $options = []): SystemLog
    {
        return self::log('warning', $action, $options);
    }

    /**
     * @param array<string, mixed> $options
     */
    public static function error(string $action, array $options = []): SystemLog
    {
        return self::log('error', $action, $options);
    }

    /**
     * @param array<string, mixed> $options
     */
    public static function log(string $level, string $action, array $options = []): SystemLog
    {
        $performedBy = $options['performed_by'] ?? Auth::user();
        $subject = $options['subject'] ?? null;
        $description = $options['description'] ?? null;
        $context = $options['context'] ?? [];

        return SystemLog::create([
            'user_id' => self::resolveUserId($performedBy),
            'level' => $level,
            'action' => $action,
            'subject_type' => $subject instanceof Model ? $subject->getMorphClass() : null,
            'subject_id' => $subject instanceof Model ? $subject->getKey() : null,
            'description' => $description,
            'context' => $context,
        ]);
    }

    private static function resolveUserId(null|int|User|Authenticatable $user): ?int
    {
        if ($user instanceof User) {
            return $user->getKey();
        }

        if ($user instanceof Authenticatable) {
            return $user->getAuthIdentifier();
        }

        return $user ?: null;
    }
}
