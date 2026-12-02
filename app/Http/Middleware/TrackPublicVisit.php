<?php

namespace App\Http\Middleware;

use App\Models\SiteVisit;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class TrackPublicVisit
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        try {
            if (
                $request->isMethod('GET')
                && $response->getStatusCode() === 200
                && ! $request->expectsJson()
                && ! $request->is('api/*', 'admin/*', 'sitemap.xml', 'robots.txt', 'up')
            ) {
                $ua = strtolower((string) $request->userAgent());
                if (preg_match('/bot|crawl|spider|slurp|curl|wget|headless/', $ua)) {
                    return $response;
                }

                $device = 'desktop';
                if (preg_match('/ipad|tablet|playbook|silk/', $ua)) {
                    $device = 'tablet';
                } elseif (preg_match('/mobile|iphone|ipod|android|blackberry|opera mini/', $ua)) {
                    $device = 'mobile';
                }

                $refHost = parse_url((string) $request->headers->get('referer', ''), PHP_URL_HOST);
                $ownHost = $request->getHost();
                if ($refHost && $refHost === $ownHost) {
                    $refHost = null;
                }

                $path = '/'.ltrim($request->path(), '/');
                if ($path === '//') {
                    $path = '/';
                }

                SiteVisit::create([
                    'path' => mb_substr($path, 0, 191),
                    'session_hash' => hash('sha256', ($request->ip() ?? '0.0.0.0').'|'.substr($ua, 0, 80).'|'.date('Y-m-d')),
                    'device_type' => $device,
                    'referrer_host' => $refHost ? mb_substr($refHost, 0, 120) : null,
                    'visit_date' => date('Y-m-d'),
                    'visited_at' => now(),
                ]);
            }
        } catch (\Throwable) {
            // Never interrupt public page delivery on telemetry error
        }

        return $response;
    }
}
