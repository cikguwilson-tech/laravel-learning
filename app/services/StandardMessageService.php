<?php

namespace App\services;

use App\services\MessageServiceInterface;

class StandardMessageService implements MessageServiceInterface
{
    public function getMessage(): string
    {
        return "Hello from StandardMessageSerice at " . now();
    }
}
