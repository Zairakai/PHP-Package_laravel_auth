<?php

declare(strict_types=1);

namespace Zairakai\LaravelAuth\Observers;

use Zairakai\LaravelAuth\Models\BlockedEmailDomain;
use Zairakai\LaravelAuth\Repositories\BlockedEmailDomainRepository;
use Zairakai\LaravelAuth\Services\EmailDomainAnalyzer;
use Zairakai\LaravelAuth\Services\EmailDomainNormalizer;

/**
 * Keeps the normalized domain and the indicators of a blocked domain, and the cached blocklist, up to date.
 */
class BlockedEmailDomainObserver
{
    public function __construct(
        protected EmailDomainNormalizer $emailDomainNormalizer,
        protected EmailDomainAnalyzer $emailDomainAnalyzer,
        protected BlockedEmailDomainRepository $blockedEmailDomainRepository,
    ) {}

    /**
     * Builds the cached blocklist again when a domain is deleted.
     */
    public function deleted(BlockedEmailDomain $blockedEmailDomain): void
    {
        $this->blockedEmailDomainRepository->refresh();
    }

    /**
     * Builds the cached blocklist again when a domain is saved.
     */
    public function saved(BlockedEmailDomain $blockedEmailDomain): void
    {
        $this->blockedEmailDomainRepository->refresh();
    }

    /**
     * Trims the domain and sets its normalized form; when the domain changed, merges in the indicators that the
     * analyzer finds.
     */
    public function saving(BlockedEmailDomain $blockedEmailDomain): void
    {
        $blockedEmailDomain->domain            = trim($blockedEmailDomain->domain);
        $blockedEmailDomain->normalized_domain = $this->emailDomainNormalizer->normalizeDomain($blockedEmailDomain->domain);

        if ($blockedEmailDomain->isDirty('domain')) {
            $blockedEmailDomain->indicators = $this->emailDomainAnalyzer->merge(
                $blockedEmailDomain->indicators ?? [],
                $blockedEmailDomain->domain,
            );
        }
    }
}
