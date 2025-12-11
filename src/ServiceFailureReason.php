<?php

declare(strict_types=1);

namespace Tetthys\DomainKernel;

/**
 * Marker interface for service-level failure reasons.
 */
interface ServiceFailureReason extends FailureReason
{
    // No additional methods for now.
}
