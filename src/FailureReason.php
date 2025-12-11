<?php

declare(strict_types=1);

namespace Tetthys\DomainKernel;

/**
 * Interface for all failure reason enums.
 *
 * Usually implemented by backed enums.
 */
interface FailureReason
{
    /**
     * Machine-readable failure code.
     */
    public function code(): string;

    /**
     * Human-readable default message.
     */
    public function message(): string;
}
