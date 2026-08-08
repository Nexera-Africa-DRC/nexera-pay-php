<?php

namespace Nexera\Pay\Errors;

class ProviderError extends NexeraError
{
    /** @var string|null */
    public $provider;
    public function __construct(int $status, array $body)
    {
        parent::__construct($status, $body);
        $this->provider = $body['provider'] ?? null;
    }
}
