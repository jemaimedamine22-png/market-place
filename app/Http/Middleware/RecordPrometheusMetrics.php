<?php

namespace App\Http\Middleware;

use App\Services\PrometheusMetrics;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RecordPrometheusMetrics
{
    public function __construct(
        private PrometheusMetrics $metrics
    ) {}

    public function handle(Request $request, Closure $next): Response
    {
        // Avoid counting Prometheus scraping requests.
        if ($request->is('api/metrics')) {
            return $next($request);
        }

        $startTime = hrtime(true);

        $response = $next($request);

        $duration = (hrtime(true) - $startTime) / 1_000_000_000;

        $route = $request->route();

        $routeName = $route
            ? ($route->getName() ?: $route->uri())
            : 'unmatched';

        $method = $request->method();
        $status = (string) $response->getStatusCode();

        $registry = $this->metrics->registry();

        $requests = $registry->getOrRegisterCounter(
            'market',
            'http_requests_total',
            'Total number of HTTP requests',
            ['method', 'route', 'status']
        );

        $requests->inc([
            $method,
            $routeName,
            $status,
        ]);

        $durationHistogram = $registry->getOrRegisterHistogram(
            'market',
            'http_request_duration_seconds',
            'HTTP request duration in seconds',
            ['method', 'route'],
            [0.005, 0.01, 0.025, 0.05, 0.1, 0.25, 0.5, 1, 2.5, 5, 10]
        );

        $durationHistogram->observe(
            $duration,
            [$method, $routeName]
        );

        return $response;
    }
}

