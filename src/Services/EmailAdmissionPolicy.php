<?php

declare(strict_types=1);

namespace Zairakai\LaravelAuth\Services;

use Zairakai\LaravelAuth\Data\EmailAdmissionResult;
use Zairakai\LaravelAuth\Repositories\BlockedEmailDomainRepository;

/**
 * The email filter: it decides whether an address may be used. It checks, in this order, that the filter is on and
 * applies to the context, that the address has a domain, that the domain is not blocked, and that it can receive mail.
 * The blocklist and the DNS checks each have a switch in the config (email_filter).
 */
class EmailAdmissionPolicy
{
    public function __construct(
        protected EmailDomainNormalizer $emailDomainNormalizer,
        protected EmailDomainDnsChecker $emailDomainDnsChecker,
        protected BlockedEmailDomainRepository $blockedEmailDomainRepository,
    ) {}

    /**
     * The verdict for an address in a context: allowed when the filter is off or does not apply to the context,
     * otherwise denied with the reason.
     */
    public function inspect(string $email, string $context = 'registration'): EmailAdmissionResult
    {
        if (
            ! $this->isEnabled()
            || ! $this->appliesTo($context)
        ) {
            return EmailAdmissionResult::allow();
        }

        $domain = $this->emailDomainNormalizer->fromEmail($email);

        if (null === $domain) {
            return EmailAdmissionResult::deny('invalid_email_domain');
        }

        $reason = $this->denialReason($domain);

        if (null !== $reason) {
            return EmailAdmissionResult::deny($reason);
        }

        return EmailAdmissionResult::allow();
    }

    protected function appliesTo(string $context): bool
    {
        return (bool) config(sprintf('laravel-auth.email_filter.apply_to.%s', $context), false);
    }

    protected function checksBlocklist(): bool
    {
        return (bool) config('laravel-auth.email_filter.check_blocklist', true);
    }

    protected function checksDns(): bool
    {
        return (bool) config('laravel-auth.email_filter.check_dns', true);
    }

    protected function denialReason(string $domain): ?string
    {
        // The blocklist is cached and light: it goes first, so that a blocked domain costs no DNS query
        if (
            $this->checksBlocklist()
            && $this->blockedEmailDomainRepository->contains($domain)
        ) {
            return 'blocked_email_domain';
        }

        if (
            $this->checksDns()
            && ! $this->emailDomainDnsChecker->canReceiveMail($domain)
        ) {
            return 'unresolvable_email_domain';
        }

        return null;
    }

    protected function isEnabled(): bool
    {
        return (bool) config('laravel-auth.email_filter.enabled', true);
    }
}
