<?php

namespace Nexera\Pay\Resources;

use Nexera\Pay\NexeraPay;

class Payments
{
    private $client;
    public function __construct(NexeraPay $c) { $this->client = $c; }

    public function create(array $params, string $idempotencyKey = null): array
    {
        return $this->client->request('POST', '/v1/payments', $params,
            $idempotencyKey ?: NexeraPay::newIdempotencyKey());
    }
    public function get(string $id): array { return $this->client->request('GET', '/v1/payments/' . $id); }
    public function list(array $params = []): array { return $this->client->request('GET', '/v1/payments', null, null, $params); }
}
