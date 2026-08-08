<?php

namespace Nexera\Pay\Resources;

use Nexera\Pay\NexeraPay;

class Refunds
{
    private $client;
    public function __construct(NexeraPay $c) { $this->client = $c; }

    public function create(string $paymentId, array $params = []): array
    {
        return $this->client->request('POST', '/v1/payments/' . $paymentId . '/refund', $params);
    }
    public function list(string $paymentId): array
    {
        return $this->client->request('GET', '/v1/payments/' . $paymentId . '/refunds');
    }
}
