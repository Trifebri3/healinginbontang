<?php

namespace App\Http\Middleware;

use Closure;
use App\Models\Visitor;
use Illuminate\Http\Request;

class TrackVisitor
{
    public function handle(Request $request, Closure $next)
    {
        if ($this->shouldTrack($request)) {
            $agent = new \Jenssegers\Agent\Agent();

            if (! $agent->isRobot()) {
                Visitor::create([
                    'ip_address' => $request->ip(),
                    'page_url'   => $request->fullUrl(),
                    'user_agent' => substr((string) $request->userAgent(), 0, 500),
                    'device'     => $agent->isTablet() ? 'Tablet' : ($agent->isMobile() ? 'Mobile' : 'Desktop'),
                    'platform'   => $agent->platform() ?: 'Lainnya',
                    'browser'    => $agent->browser() ?: 'Lainnya',
                    'visit_date' => now()->toDateString(),
                ]);
            }
        }

        return $next($request);
    }

    private function shouldTrack(Request $request): bool
    {
        if (! $request->isMethod('GET')) {
            return false;
        }

        if ($request->expectsJson() || $request->ajax()) {
            return false;
        }

        return ! $request->is(
            'admin',
            'admin/*',
            'dashboard',
            'login',
            'register',
            'logout',
            'profile',
            'profile/*',
            'lang/*',
            'track-click/*',
            'up',
            'robots.txt',
            'sitemap.xml',
            'llms.txt',
            'llms-full.txt',
            'ai-catalog.json',
            '.well-known/*'
        );
    }
}
