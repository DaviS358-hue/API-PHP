<?php

namespace Exception;

use JetBrains\PhpStorm\Pure;

class NullResultException extends \RuntimeException
{
    #override
    public function __construct(string $message, int $code)
    {
        parent::__construct($message, $code);
    }

}