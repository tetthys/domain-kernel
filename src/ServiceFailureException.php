<?php

declare(strict_types=1);

namespace Tetthys\DomainKernel;

use Throwable;

/**
 * Base exception for application service failures.
 */
abstract class ServiceFailureException extends FailureException
{
    /**
     * @param ServiceFailureReason $reason
     * @param array<string, mixed> $context
     */
    public function __construct(
        FailureReason $reason,
        array $context = [],
        ?Throwable $previous = null,
    ) {
        parent::__construct($reason, $context, $previous);
    }
}
