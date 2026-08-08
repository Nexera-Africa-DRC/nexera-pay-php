<?php

namespace Nexera\Pay;

class Signature
{
    /** Signature HMAC-SHA256 pour authentifier les requêtes. Retourne 'sha256=<hex>'. */
    public static function compute(string $secret, string $timestamp, string $method, string $path, string $body = ''): string
    {
        $payload = $timestamp . '.' . strtoupper($method) . '.' . $path . '.' . $body;
        return 'sha256=' . hash_hmac('sha256', $payload, $secret);
    }
}
