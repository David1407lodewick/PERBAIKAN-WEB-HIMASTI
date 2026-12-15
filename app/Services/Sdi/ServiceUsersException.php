<?php

namespace App\Services\Sdi;

use RuntimeException;

class ServiceUsersException extends RuntimeException
{
    public function __construct(
        string $message,
        public readonly int $httpStatus = 0,
        public readonly string $apiStatus = 'error'
    ) {
        parent::__construct($message, $httpStatus);
    }
}
