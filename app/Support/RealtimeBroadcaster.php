<?php

namespace App\Support;

use Illuminate\Support\Facades\Log;
use Throwable;

class RealtimeBroadcaster
{
    public static function dispatch(object $event): void
    {
        try {
            event($event);
        } catch (Throwable $e) {
            Log::warning('Realtime broadcast failed (is Reverb running?): '.$e->getMessage());
        }
    }
}

