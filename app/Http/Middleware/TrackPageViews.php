<?php

namespace App\Http\Middleware;

use App\Models\PageView;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class TrackPageViews
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        try {
            if ($request->isMethod('GET')
                && !$request->is('admin*')
                && !$request->is('api/*')
                && !$request->is('lang/*')
                && !$request->ajax()
                && $response->getStatusCode() === 200
            ) {
                $path = '/' . ltrim($request->path(), '/');
                $ua = strtolower($request->userAgent() ?? '');
                $device = 'desktop';
                if (preg_match('/(tablet|ipad|playbook|silk)|(android(?!.*mobi))/i', $ua)) {
                    $device = 'tablet';
                } elseif (preg_match('/(mobi|iphone|ipod|android|blackberry|iemobile|opera mini)/i', $ua)) {
                    $device = 'mobile';
                }

                $pageMap = [
                    '/' => 'Home',
                    '/about' => 'About Us',
                    '/resorts' => 'Resorts',
                    '/diving' => 'Diving',
                    '/activities' => 'Activities',
                    '/commerce' => 'Local Market',
                    '/conservation' => 'Conservation',
                    '/map' => 'Eco Map',
                    '/education' => 'Stories & Hub',
                    '/experiences' => 'Experiences',
                    '/gallery' => 'Gallery',
                ];

                $pageName = $pageMap[$path] ?? (str_starts_with($path, '/education/') ? 'Article Detail' : ucfirst(trim($path, '/')));

                PageView::create([
                    'path' => substr($path, 0, 255),
                    'page_name' => substr($pageName, 0, 100),
                    'locale' => session('locale', 'id'),
                    'device_type' => $device,
                    'ip_hash' => hash('sha256', ($request->ip() ?? '0.0.0.0') . date('Y-m-d')),
                    'referrer' => $request->headers->get('referer') ? substr($request->headers->get('referer'), 0, 255) : null,
                    'visited_at' => now(),
                ]);
            }
        } catch (\Throwable $e) {
            // Never break page rendering if analytics logging fails
        }

        return $response;
    }
}
