<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsApproved
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // if user is not authenticated or is main admin, proceed normally
        if (!auth()->check() || auth()->user()->is_main_admin) {
            return $next($request);
        }

        // allow access to approval.pending route without approval check
        if ($request->routeIs('approval.pending')) {
            return $next($request);
        }

        // allow access to logout route
        if ($request->routeIs('logout')) {
            return $next($request);
        }

        // allow access to kegiatan-related routes (rencana and monitoring) even while pending approval
        // This allows users to work on kegiatan while waiting for admin approval
        if ($request->routeIs('rencana.index', 'rencana.store', 'rencana.edit', 'rencana.update', 'rencana.markAsReady', 'rencana.destroy', 
            'monitoring.kegiatan', 'monitoring.kegiatan.store', 'monitoring.kegiatan.index', 'monitoring.kegiatan.edit', 'monitoring.kegiatan.update', 
            'monitoring.kegiatan.data', 'monitoring.kegiatan.photos', 'monitoring.kegiatan.uploadPhoto', 'monitoring.kegiatan.deletePhoto', 
            'monitoring.kegiatan.markAsRealized', 'monitoring.kegiatan.destroy', 'laporan.kegiatan')) {
            return $next($request);
        }

        // if user is not approved, redirect to pending approval page
        if (auth()->user()->status !== 'approved') {
            return redirect()->route('approval.pending');
        }

        return $next($request);
    }
}
