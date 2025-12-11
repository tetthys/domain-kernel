<?php

declare(strict_types=1);

namespace Tetthys\DomainKernel;

/**
 * Provides a convenient abortWith() helper for application services.
 *
 * Services using this trait must implement newServiceFailure()
 * and return a concrete ServiceFailureException.
 */
trait ServiceFailable
{
    /**
     * Abort execution immediately with a typed service failure.
     *
     * @param array<string, mixed> $context
     *
     * @return never
     */
    protected function abortWith(
        ServiceFailureReason $reason,
        array $context = [],
    ): never {
        throw $this->newServiceFailure($reason, $context);
    }

    /**
     * Factory method that returns a concrete failure exception.
     *
     * @param array<string, mixed> $context
     */
    abstract protected function newServiceFailure(
        ServiceFailureReason $reason,
        array $context = [],
    ): ServiceFailureException;
}
