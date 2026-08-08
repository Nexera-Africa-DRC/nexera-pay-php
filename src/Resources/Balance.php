<?php

namespace Nexera\Pay\Resources;

use Nexera\Pay\NexeraPay;

class Balance
{
    private $client;
    public function __construct(NexeraPay $c) { $this->client = $c; }
    public function get(): array { return $this->client->request('GET', '/v1/balance'); }
}
