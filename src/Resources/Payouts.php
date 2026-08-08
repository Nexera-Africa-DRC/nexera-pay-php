<?php

namespace Nexera\Pay\Resources;

use Nexera\Pay\NexeraPay;

class Payouts
{
    private $client;
    public function __construct(NexeraPay $c) { $this->client = $c; }

    public function create(array $params, string $idempotencyKey = null): array
    {
        if (!isset($params['method'])) $params['method'] = 'mobile_money';
        return $this->client->request('POST', '/v1/payouts', $params,
            $idempotencyKey ?: NexeraPay::newIdempotencyKey());
    }
    public function get(string $id): array { return $this->client->request('GET', '/v1/payouts/' . $id); }
    public function list(array $params = []): array { return $this->client->request('GET', '/v1/payouts', null, null, $params); }
}
