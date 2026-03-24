<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ReplacePrimaryColor
{
    public function handle(Request $request, Closure $next): Response
    {
        /** @var Response $response */
        $response = $next($request);

        $primary = (string) config('app.primary_color', '#065F46');
        if ($primary === '' || strtolower($primary) === '#065f46') {
            return $response;
        }

        $contentType = (string) $response->headers->get('Content-Type', '');
        if (!str_contains(strtolower($contentType), 'text/html')) {
            return $response;
        }

        $content = $response->getContent();
        if (!is_string($content) || $content === '') {
            return $response;
        }

        $replacements = [
            '#065F46' => $primary,
            '#065f46' => strtolower($primary),
            '#0F3D2E' => $primary,
            '#0f3d2e' => strtolower($primary),
            '#054D38' => $primary,
            '#054d38' => strtolower($primary),
            '#1a5c43' => strtolower($primary),
        ];

        $response->setContent(str_replace(array_keys($replacements), array_values($replacements), $content));

        return $response;
    }
}
