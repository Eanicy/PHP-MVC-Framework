<?php
declare(strict_types=1);

namespace Core\Http;

enum HttpMethod: string
{
    // Browser reads and normal links arrive as GET.
    case GET    = 'GET';
    // HTML create/edit/delete forms submit as POST before optional method spoofing.
    case POST   = 'POST';
    // Updates are represented as PUT after Request::capture() reads _method=PUT.
    case PUT    = 'PUT';
    // Deletes are represented as DELETE after Request::capture() reads _method=DELETE.
    case DELETE = 'DELETE';

    // Called by Request::capture() to normalize $_SERVER['REQUEST_METHOD'] and optional _method fields.
    public static function fromRequest(string $serverMethod, array $postBody): self
    {
        // Normalize the raw server method so matching is case-insensitive.
        $serverMethod = strtoupper($serverMethod);

        // HTML forms only support GET/POST, so POST bodies may spoof PUT or DELETE with a hidden field.
        if ($serverMethod === 'POST' && isset($postBody['_method'])) {
            // Convert the hidden _method value into uppercase before enum lookup.
            $spoofed = strtoupper((string) $postBody['_method']);

            // Try to turn the spoofed string into one of this enum's cases.
            $spoofedMethod = self::tryFrom($spoofed);
            // Use the spoofed method when it is supported by the framework.
            if ($spoofedMethod !== null) {
                return $spoofedMethod;
            }
            // Invalid spoofed values fall back to the real POST request.
            return self::POST;
        }

        // Convert normal server methods like GET or POST into enum cases.
        $method = self::tryFrom($serverMethod);
        // Return the parsed method when it is supported.
        if ($method !== null) {
            return $method;
        }

        // Unknown methods safely become GET so the router has a predictable method value.
        return self::GET;
    }
}
