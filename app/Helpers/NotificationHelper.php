<?php

namespace App\Helpers;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class NotificationHelper
{
    public static function send(int $userId, string $type, string $message, array $extra = []): void
    {
        try {
            DB::table('notifications')->insert([
                'id'              => Str::uuid()->toString(),
                'type'            => $type,
                'notifiable_type' => 'App\Models\User',
                'notifiable_id'   => $userId,
                'data'            => json_encode(array_merge(['message' => $message], $extra)),
                'read_at'         => null,
                'created_at'      => now(),
                'updated_at'      => now(),
            ]);
        } catch (\Exception $e) {
            Log::error('Notification error: ' . $e->getMessage());
        }
    }
}