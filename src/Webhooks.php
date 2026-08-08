<?php

namespace Nexera\Pay;

class Webhooks
{
    /**
     * Vérifie X-Nexera-Signature (format Stripe : t=ts,v1=hex).
     * Retourne true si valide ET timestamp fresh.
     */
    public static function verifySignature(string $secret, string $signatureHeader, string $body, int $toleranceSeconds = 300): bool
    {
        if (empty($secret) || empty($signatureHeader)) return false;
        $parts = [];
        foreach (explode(',', $signatureHeader) as $p) {
            $pos = strpos($p, '=');
            if ($pos === false) continue;
            $parts[substr($p, 0, $pos)] = substr($p, $pos + 1);
        }
        if (empty($parts['t']) || empty($parts['v1'])) return false;
        $ts = (int) $parts['t'];
        if (abs(time() - $ts) > $toleranceSeconds) return false;
        $expected = hash_hmac('sha256', $ts . '.' . $body, $secret);
        return hash_equals($expected, $parts['v1']);
    }
}
