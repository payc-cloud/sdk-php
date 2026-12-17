<?php

declare(strict_types=1);

namespace PayC;

final class PayCException extends \RuntimeException
{
    public function __construct(
        public readonly string $tipo,
        string $message,
        public readonly ?int $status = null,
        public readonly ?array $data = null,
    ) {
        parent::__construct($message);
    }
}
