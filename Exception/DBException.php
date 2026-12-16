<?php

namespace Exception;

use JetBrains\PhpStorm\Pure;
use RuntimeException;

class DBException extends RuntimeException
{

    private ?int $secondCode;
    #[Pure]
    public function __construct(string $message, int $code, ?int $secondCode = null)
    {
        parent::__construct($message, $code);
        $this->secondCode = $secondCode;
    }

    public function getSecondCode(): ?int
    {
        return $this->secondCode;
    }

}