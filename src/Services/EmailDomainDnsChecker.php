<?php

declare(strict_types=1);

namespace Zairakai\LaravelAuth\Services;

use Zairakai\LaravelAuth\Contracts\DnsRecordChecker;

/**
 * Tells whether a domain can receive mail: one record of the types that are set (MX by default) is enough.
 */
class EmailDomainDnsChecker
{
    /**
     * @param array<int, string> $recordTypes the records that prove the domain can receive mail (one is enough)
     */
    public function __construct(
        protected DnsRecordChecker $dnsRecordChecker,
        protected array $recordTypes = ['MX'],
    ) {}

    /**
     * Whether the domain has a record of one of the types that are set. An empty domain cannot receive mail.
     */
    public function canReceiveMail(string $domain): bool
    {
        $normalizedDomain = mb_strtolower(trim($domain));

        if ('' === $normalizedDomain) {
            return false;
        }

        return array_any(
            $this->recordTypes,
            fn (string $recordType): bool => $this->dnsRecordChecker->hasRecords($normalizedDomain, $recordType),
        );
    }
}
