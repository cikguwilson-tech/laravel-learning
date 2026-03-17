<?php

namespace App\Services;

use App\services\MessageServiceInterface;

class SingletonMessageSerice implements MessageServiceInterface
{
    public string $timestamp;
    public function __construct()
    {
        $this->timestamp = now();
    }
    public function getMessage(): string
    {
        return "Hello from SingletonMessageService at {$this->timestamp}";
    }
}