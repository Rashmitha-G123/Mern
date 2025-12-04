<?php

namespace App\Traits;

use App\Models\ActivityLog;
use Illuminate\Support\Facades\Auth;

trait LogsActivity
{
    public static function bootLogsActivity()
    {
        // ✅ Skip if disabled in config (to avoid duplicates when triggers are used)
        if (!config('audit.eloquent_crud_enabled', false)) {
            return;
        }

        static::created(function ($model) {
            // log create
        });

        static::updated(function ($model) {
            // log update
        });

        static::deleted(function ($model) {
            // log delete
        });
    }
}
