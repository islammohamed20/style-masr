<?php

namespace App\Http\Middleware;

use App\Models\Setting;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckMaintenance
{
    public function handle(Request $request, Closure $next): Response
    {
        // Allow admin access
        if ($request->user()?->is_admin) {
            return $next($request);
        }

        // Allow all admin routes (/control-style/*)
        if (str_starts_with($request->path(), 'control-style')) {
            return $next($request);
        }

        // Allow specific routes (login, register, etc.)
        $allowedRoutes = ['login', 'register', 'password.request', 'password.email', 'password.reset'];
        if (in_array($request->route()?->getName(), $allowedRoutes)) {
            return $next($request);
        }

        // Check maintenance mode
        $maintenanceMode = Setting::get('maintenance_mode', false);
        $maintenanceType = Setting::get('maintenance_type', 'maintenance'); // 'maintenance' or 'coming_soon'
        $maintenanceUntil = Setting::get('maintenance_until');

        if ($maintenanceMode) {
            // Check if maintenance period has ended
            if ($maintenanceUntil && now()->isAfter($maintenanceUntil)) {
                // Auto-disable maintenance
                Setting::set('maintenance_mode', false, 'boolean', 'maintenance');
                return $next($request);
            }

            // Show maintenance/coming-soon page
            $view = $maintenanceType === 'coming_soon' ? 'coming-soon' : 'maintenance';
            return response()->view($view, [
                'maintenanceUntil' => $maintenanceUntil,
                'maintenanceType' => $maintenanceType,
            ]);
        }

        return $next($request);
    }
}
