<?php

declare(strict_types=1);

namespace Tetthys\DomainKernel;

use Throwable;

/**
 * Base exception for failures with a typed FailureReason.
 */
abstract class FailureException extends DomainException
{
    /**
     * @param array<string, mixed> $context
     */
    public function __construct(
        public readonly FailureReason $reason,
        array $context = [],
        ?Throwable $previous = null,
    ) {
        // Inject reason code into context for logging/transport
        $context = ['reason' => $reason->code()] + $context;

        parent::__construct(
            $reason->message(),
            $context,
            $previous,
        );
    }
}
