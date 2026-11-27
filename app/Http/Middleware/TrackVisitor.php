<?php

namespace App\Http\Middleware;

use Closure;
use App\Models\Visitor;
use Illuminate\Http\Request;
use Jenssegers\Agent\Agent; // Opsional: Butuh library 'jenssegers/agent'

class TrackVisitor
{
    public function handle(Request $request, Closure $next)
    {
        $agent = new \Jenssegers\Agent\Agent();

        Visitor::create([
            'ip_address' => $request->ip(),
            'page_url'   => $request->fullUrl(),
            'user_agent' => $request->userAgent(),
            'device'     => $agent->isMobile() ? 'Mobile' : ($agent->isTablet() ? 'Tablet' : 'Desktop'),
            'platform'   => $agent->platform(),
            'browser'    => $agent->browser(),
            'visit_date' => now()->toDateString(),
        ]);

        return $next($request);
    }
}
