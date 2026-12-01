<?php

declare(strict_types=1);

namespace Zairakai\LaravelAuth\Data;

/**
 * The verdict of the email filter on an address: allowed, or denied with a reason (invalid_email_domain,
 * blocked_email_domain or unresolvable_email_domain).
 */
class EmailAdmissionResult
{
    public function __construct(
        public bool $allowed,
        public ?string $reason = null,
    ) {}

    /**
     * An allowed verdict.
     */
    public static function allow(): self
    {
        return new self(true);
    }

    /**
     * A denied verdict, with its reason.
     */
    public static function deny(string $reason): self
    {
        return new self(false, $reason);
    }
}
