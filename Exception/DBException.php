<?php

namespace Exception;

use JetBrains\PhpStorm\Pure;
use RuntimeException;

class DBException extends RuntimeException
{
    #[Pure]
    public function __construct(string $message, int $code)
    {
        parent::__construct($message, $code);
    }

}