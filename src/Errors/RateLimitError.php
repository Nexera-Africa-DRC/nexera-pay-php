<?php

namespace Nexera\Pay\Errors;

class RateLimitError extends NexeraError
{
    /** @var int|null */
    public $retryAfter;
    public function __construct(int $status, array $body)
    {
        parent::__construct($status, $body);
        $this->retryAfter = $body['retry_after'] ?? null;
    }
}
