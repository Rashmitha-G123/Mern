<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class SetDBAuditContext
{
    public function handle(Request $request, Closure $next)
    {
        // Use null-safe values
        $userId    = Auth::id();
        $ip        = $request->ip();
        $userAgent = substr((string) $request->userAgent(), 0, 191);

        // Set MySQL session variables (exist only for this connection)
        DB::statement('SET @audit_user_id := ?', [$userId]);
        DB::statement('SET @audit_source := "db"'); // triggers write 'db'; app logs can write 'app'
        DB::statement('SET @audit_ip := ?', [$ip]);
        DB::statement('SET @audit_ua := ?', [$userAgent]);

        return $next($request);
    }
}
