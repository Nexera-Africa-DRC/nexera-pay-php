<?php

namespace Nexera\Pay;

/**
 * Client Nexera Pay — SDK PHP officiel.
 *
 * Usage :
 *   $nexera = new \Nexera\Pay\NexeraPay('nex_test_...', 'sk_...');
 *   $payment = $nexera->payments->create([
 *       'amount' => 10000, 'currency' => 'USD', 'method' => 'mobile_money',
 *       'operator' => 'mpesa', 'phone' => '243812345001', 'reference' => 'INV-001',
 *   ]);
 */
class NexeraPay
{
    const VERSION = '0.1.0';
    const DEFAULT_BASE_URL = 'https://pay.nexera.africa';

    public $payments;
    public $payouts;
    public $refunds;
    public $balance;
    public $settlements;

    /** @var string */
    private $apiKey;
    /** @var string */
    private $secret;
    /** @var string */
    private $baseUrl;
    /** @var int */
    private $timeout;

    public function __construct(string $apiKey, string $secret, string $baseUrl = self::DEFAULT_BASE_URL, int $timeout = 30)
    {
        if (empty($apiKey)) throw new \InvalidArgumentException('apiKey requis');
        if (empty($secret)) throw new \InvalidArgumentException('secret requis');
        $this->apiKey = $apiKey;
        $this->secret = $secret;
        $this->baseUrl = rtrim($baseUrl, '/');
        $this->timeout = $timeout;

        $this->payments = new Resources\Payments($this);
        $this->payouts = new Resources\Payouts($this);
        $this->refunds = new Resources\Refunds($this);
        $this->balance = new Resources\Balance($this);
        $this->settlements = new Resources\Settlements($this);
    }

    /** @internal Utilisé par les Resources */
    public function request(string $method, string $path, array $body = null, string $idempotencyKey = null, array $params = null): array
    {
        $url = $this->baseUrl . $path;
        if ($params) {
            $qs = http_build_query(array_filter($params, fn($v) => $v !== null && $v !== ''));
            if ($qs) $url .= '?' . $qs;
        }

        $bodyStr = $body !== null ? json_encode($body, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) : '';
        $ts = (string) time();
        $headers = [
            'Authorization: Bearer ' . $this->apiKey,
            'Content-Type: application/json',
            'User-Agent: nexera-pay-php/' . self::VERSION,
        ];
        if (strtoupper($method) !== 'GET') {
            $headers[] = 'X-Timestamp: ' . $ts;
            $headers[] = 'X-Signature: ' . Signature::compute($this->secret, $ts, $method, $path, $bodyStr);
        }
        if ($idempotencyKey) $headers[] = 'Idempotency-Key: ' . $idempotencyKey;

        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_CUSTOMREQUEST => strtoupper($method),
            CURLOPT_HTTPHEADER => $headers,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => $this->timeout,
            CURLOPT_SSL_VERIFYPEER => true,
        ]);
        if ($bodyStr !== '') curl_setopt($ch, CURLOPT_POSTFIELDS, $bodyStr);

        $rawResp = curl_exec($ch);
        $status = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $err = curl_error($ch);
        curl_close($ch);

        if ($rawResp === false) {
            throw new Errors\NexeraError(0, ['title' => 'cURL error: ' . $err]);
        }

        $data = json_decode($rawResp, true);
        if (!is_array($data)) $data = ['raw' => $rawResp];

        if ($status >= 200 && $status < 300) return $data;
        throw Errors\ErrorFactory::make($status, $data);
    }

    /** Génère un idempotency-key UUIDv4. */
    public static function newIdempotencyKey(): string
    {
        $bytes = random_bytes(16);
        $bytes[6] = chr((ord($bytes[6]) & 0x0f) | 0x40);
        $bytes[8] = chr((ord($bytes[8]) & 0x3f) | 0x80);
        return vsprintf('%s%s-%s-%s-%s-%s%s%s', str_split(bin2hex($bytes), 4));
    }
}
