<?php

namespace Nexera\Pay\Resources;

use Nexera\Pay\NexeraPay;

class Settlements
{
    private $client;
    public function __construct(NexeraPay $c) { $this->client = $c; }
    public function list(array $params = []): array { return $this->client->request('GET', '/v1/settlements', null, null, $params); }
}
