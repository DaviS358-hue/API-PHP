<?php

namespace Exception;

use JetBrains\PhpStorm\Pure;

class NullResultExcepition extends \RuntimeException
{
    #override
    public function __construct(string $message, int $code)
    {
        parent::__construct($message, $code);
    }

}