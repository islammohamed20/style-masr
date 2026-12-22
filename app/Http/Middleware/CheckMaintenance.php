<?php

namespace App\Http\Middleware;

use App\Models\Setting;
use App\Support\MaintenanceWindow;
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

        // Maintenance mode, possibly limited to a start and end time (see MaintenanceWindow)
        if (MaintenanceWindow::state() === MaintenanceWindow::ACTIVE) {
            $maintenanceType = Setting::get('maintenance_type', 'maintenance'); // 'maintenance' or 'coming_soon'
            $view = $maintenanceType === 'coming_soon' ? 'coming-soon' : 'maintenance';

            return response()->view($view, [
                // UTC with "Z", so the countdown is right in the visitor's own time zone
                'maintenanceUntil' => MaintenanceWindow::until()?->toIso8601ZuluString(),
                'maintenanceType' => $maintenanceType,
            ], 503)->header('Retry-After', '3600');
        }

        return $next($request);
    }
}
