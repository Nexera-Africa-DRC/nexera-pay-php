<?php

namespace Nexera\Pay\Errors;

class ErrorFactory
{
    public static function make(int $status, array $body): NexeraError
    {
        $type = $body['type'] ?? '';
        if (strpos($type, 'signature-invalid') !== false) return new SignatureError($status, $body);
        if (strpos($type, 'auth') !== false || strpos($type, 'api-key') !== false) return new AuthError($status, $body);
        if (strpos($type, 'idempotency') !== false) return new IdempotencyConflictError($status, $body);
        if (strpos($type, 'rate-limit') !== false) return new RateLimitError($status, $body);
        if (strpos($type, 'validation') !== false) return new ValidationError($status, $body);
        if (strpos($type, 'provider') !== false) return new ProviderError($status, $body);
        return new NexeraError($status, $body);
    }
}
