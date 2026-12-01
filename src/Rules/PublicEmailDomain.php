<?php

declare(strict_types=1);

namespace Zairakai\LaravelAuth\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Zairakai\LaravelAuth\Services\EmailAdmissionPolicy;

/**
 * A validation rule that refuses an email address when the email filter denies its domain: invalid, blocked, or unable
 * to receive mail. The context (registration by default) says which setting of apply_to decides whether the filter
 * runs.
 */
class PublicEmailDomain implements ValidationRule
{
    public function __construct(
        protected EmailAdmissionPolicy $emailAdmissionPolicy,
        protected string $context = 'registration',
    ) {}

    /**
     * Fails the attribute with the reason of the filter. A value that is not a string, or is empty, is left to the
     * other rules.
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (
            ! is_string($value)
            || '' === trim($value)
        ) {
            return;
        }

        $emailAdmissionResult = $this->emailAdmissionPolicy->inspect($value, $this->context);

        if (
            ! $emailAdmissionResult->allowed
            && null !== $emailAdmissionResult->reason
        ) {
            $fail($emailAdmissionResult->reason);
        }
    }
}
