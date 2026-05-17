<?php
declare(strict_types=1);

namespace Core\Http;

enum HttpMethod: string
{
    case GET    = 'GET';
    case POST   = 'POST';
    case PUT    = 'PUT';
    case DELETE = 'DELETE';

    

    public static function fromRequest(string $serverMethod, array $postBody): self
    {
        $serverMethod = strtoupper($serverMethod);

        
        if ($serverMethod === 'POST' && isset($postBody['_method'])) {
            $spoofed = strtoupper((string) $postBody['_method']);

            $spoofedMethod = self::tryFrom($spoofed);
            if ($spoofedMethod !== null) {
                return $spoofedMethod;
            }
            return self::POST;
        }

        $method = self::tryFrom($serverMethod);
        if ($method !== null) {
            return $method;
        }

        
        return self::GET;
    }
}
