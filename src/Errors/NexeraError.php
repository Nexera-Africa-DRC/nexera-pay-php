<?php

namespace Nexera\Pay\Errors;

class NexeraError extends \Exception
{
    /** @var int */
    public $status;
    /** @var string */
    public $type;
    /** @var string|null */
    public $detail;
    /** @var string|null */
    public $requestId;
    /** @var array */
    public $raw;

    public function __construct(int $status, array $body)
    {
        $title = $body['title'] ?? $body['message'] ?? "HTTP $status";
        parent::__construct($title, $status);
        $this->status = $status;
        $this->type = $body['type'] ?? '';
        $this->detail = $body['detail'] ?? null;
        $this->requestId = $body['request_id'] ?? null;
        $this->raw = $body;
    }
}
