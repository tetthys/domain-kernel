<?php

declare(strict_types=1);

namespace Tetthys\DomainKernel;

use Exception;
use Throwable;

/**
 * Base domain exception for all bounded contexts.
 */
abstract class DomainException extends Exception
{
    /**
     * @param array<string, mixed> $context
     */
    public function __construct(
        string $message = '',
        public readonly array $context = [],
        ?Throwable $previous = null,
    ) {
        parent::__construct($message, 0, $previous);
    }

    /**
     * Backwards-compatible accessor for context.
     *
     * @return array<string, mixed>
     */
    public function context(): array
    {
        return $this->context;
    }
}
