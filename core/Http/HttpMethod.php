<?php
declare(strict_types=1);

namespace Core\Http;

enum HttpMethod: string
{
    case GET    = 'GET';
    case POST   = 'POST';
    case PUT    = 'PUT';
    case PATCH  = 'PATCH';
    case DELETE = 'DELETE';

    public static function fromRequest(string $serverMethod, array $post): self
    {
        $serverMethod = strtoupper($serverMethod);
        
        if ($serverMethod === 'POST' && isset($post['_method'])) {
            $spoof = strtoupper((string) $post['_method']);
            return self::tryFrom($spoof) ?? self::POST;
        }
        return self::tryFrom($serverMethod) ?? self::GET;
    }
}
