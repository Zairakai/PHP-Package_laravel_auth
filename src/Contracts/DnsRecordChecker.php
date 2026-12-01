<?php

declare(strict_types=1);

namespace Zairakai\LaravelAuth\Contracts;

/**
 * What the email filter asks of the DNS: whether a domain has records of a type. The service provider binds
 * NativeDnsRecordChecker, which reads the DNS of the server.
 */
interface DnsRecordChecker
{
    /**
     * Whether the domain has at least one record of this type (such as MX).
     */
    public function hasRecords(string $domain, string $type): bool;
}
