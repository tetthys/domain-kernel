<?php

declare(strict_types=1);

namespace Tetthys\DomainKernel;

/**
 * Mixin for application services that want a convenient fail() helper.
 */
trait ServiceFailable
{
    /**
     * @param array<string, mixed> $context
     *
     * @return never
     */
    protected function fail(ServiceFailureReason $reason, array $context = []): never
    {
        throw $this->newServiceFailure($reason, $context);
    }

    /**
     * Factory method that concrete services must implement
     * to create their own ServiceFailureException instance.
     *
     * @param array<string, mixed> $context
     */
    abstract protected function newServiceFailure(
        ServiceFailureReason $reason,
        array $context = [],
    ): ServiceFailureException;
}
