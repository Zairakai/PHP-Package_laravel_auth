<?php

declare(strict_types=1);

namespace Zairakai\LaravelAuth;

use Illuminate\Contracts\Config\Repository as ConfigRepository;
use Illuminate\Support\ServiceProvider;
use Zairakai\LaravelAuth\Contracts\DnsRecordChecker;
use Zairakai\LaravelAuth\Http\Responses\LoginResponse;
use Zairakai\LaravelAuth\Http\Responses\LogoutResponse;
use Zairakai\LaravelAuth\Http\Responses\PasswordResetResponse;
use Zairakai\LaravelAuth\Http\Responses\RegisterResponse;
use Zairakai\LaravelAuth\Http\Responses\TwoFactorLoginResponse;
use Zairakai\LaravelAuth\Http\Responses\VerifyEmailResponse;
use Zairakai\LaravelAuth\Repositories\BlockedEmailDomainRepository;
use Zairakai\LaravelAuth\Rules\PublicEmailDomain;
use Zairakai\LaravelAuth\Services\EmailAdmissionPolicy;
use Zairakai\LaravelAuth\Services\EmailDomainDnsChecker;
use Zairakai\LaravelAuth\Services\EmailDomainNormalizer;
use Zairakai\LaravelAuth\Services\NativeDnsRecordChecker;
use Zairakai\LaravelAuth\Support\FortifyFeatureSet;
use Zairakai\LaravelAuth\Support\StatefulDomains;

/**
 * Sets up the package. It loads the migration and the translations, publishes the config, the migration and the
 * translations (the tags zairakai-config, zairakai-migrations and zairakai-translations), writes the settings of
 * Fortify and Sanctum from the config of the package, and binds the email filter and the responses of the endpoints.
 */
class LaravelAuthServiceProvider extends ServiceProvider
{
    private const string MIGRATION = '2026_04_22_000000_create_blocked_email_domains_table.php';

    /**
     * Loads the migration (unless load_migrations is false) and the translations, and publishes the config, the
     * migration and the translations.
     */
    public function boot(): void
    {
        if ((bool) config('laravel-auth.load_migrations', true)) {
            $this->loadMigrationsFrom(__DIR__ . '/../database/migrations');
        }

        $this->loadTranslationsFrom(__DIR__ . '/../resources/lang', 'laravel-auth');

        if ($this->app->runningInConsole()) {
            $this->publishes([
                __DIR__ . '/../config/laravel-auth.php' => config_path('laravel-auth.php'),
            ], 'zairakai-config');

            // The same file name as in the package: publishing again with --force replaces it
            $migration = self::MIGRATION;

            $this->publishes([
                __DIR__ . '/../database/migrations/' . $migration => database_path('migrations/' . $migration),
            ], 'zairakai-migrations');

            $this->publishes([
                __DIR__ . '/../resources/lang' => lang_path('vendor/laravel-auth'),
            ], 'zairakai-translations');
        }
    }

    /**
     * Merges the config, writes the settings of Fortify and Sanctum from it (unless configure_runtime is false), and
     * binds the email filter and the responses of the endpoints.
     */
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__ . '/../config/laravel-auth.php', 'laravel-auth');

        /** @var ConfigRepository $configRepository */
        $configRepository = $this->app->make('config');

        if ((bool) $configRepository->get('laravel-auth.configure_runtime', true)) {
            $this->configureFortify($configRepository);
            $this->configureSanctum($configRepository);
        }

        $this->registerEmailFilterBindings();
        $this->registerResponseBindings();
    }

    protected function configureFortify(ConfigRepository $configRepository): void
    {
        $fortifyConfig  = $configRepository->get('laravel-auth.fortify', []);
        $fortify        = is_array($fortifyConfig)
            ? $fortifyConfig
            : [];
        $redirectConfig = $configRepository->get('laravel-auth.redirects', []);
        $redirects      = is_array($redirectConfig)
            ? $redirectConfig
            : [];
        $featureConfig  = $configRepository->get('laravel-auth.features', []);

        /** @var array<string, mixed> $features */
        $features = is_array($featureConfig)
            ? $featureConfig
            : [];

        $configRepository->set('fortify.guard', $fortify['guard'] ?? 'web');
        $configRepository->set('fortify.passwords', $fortify['passwords'] ?? 'users');
        $configRepository->set('fortify.prefix', $fortify['prefix'] ?? '');
        $configRepository->set('fortify.domain', $fortify['domain'] ?? null);
        $configRepository->set('fortify.home', $fortify['home'] ?? '/dashboard');
        $configRepository->set('fortify.views', $fortify['views'] ?? false);
        $configRepository->set('fortify.auth_middleware', $fortify['auth_middleware'] ?? 'auth');
        $configRepository->set(
            'fortify.lowercase_usernames',
            $fortify['lowercase_usernames'] ?? true,
        );
        $configRepository->set('fortify.middleware', $fortify['middleware'] ?? ['web']);
        $configRepository->set('fortify.limiters', $fortify['limiters'] ?? []);
        $configRepository->set('fortify.username', $fortify['username'] ?? 'email');
        $configRepository->set('fortify.email', $fortify['email'] ?? 'email');
        $configRepository->set('fortify.redirects', $redirects);
        $configRepository->set(
            'fortify.features',
            FortifyFeatureSet::fromConfig($features),
        );
    }

    protected function configureSanctum(ConfigRepository $configRepository): void
    {
        $sanctumConfig   = $configRepository->get('laravel-auth.sanctum', []);
        $sanctum         = is_array($sanctumConfig)
            ? $sanctumConfig
            : [];
        $statefulDomains = $sanctum['stateful'] ?? '';

        $configRepository->set(
            'sanctum.stateful',
            StatefulDomains::parse(
                is_string($statefulDomains)
                    ? $statefulDomains
                    : '',
            ),
        );
        $configRepository->set('sanctum.guard', $sanctum['guard'] ?? ['web']);
    }

    /**
     * @return array<int, string>
     */
    protected function dnsRecordTypes(): array
    {
        $configured = config('laravel-auth.email_filter.dns_record_types', ['MX']);
        $types      = is_array($configured)
            ? array_values(array_filter($configured, is_string(...)))
            : [];

        return [] === $types
            ? ['MX']
            : array_map(strtoupper(...), $types);
    }

    protected function registerEmailFilterBindings(): void
    {
        $this->app->singleton(DnsRecordChecker::class, NativeDnsRecordChecker::class);
        $this->app->singleton(EmailDomainNormalizer::class);
        $this->app->singleton(
            EmailDomainDnsChecker::class,
            fn (): EmailDomainDnsChecker => new EmailDomainDnsChecker(
                $this->app->make(DnsRecordChecker::class),
                $this->dnsRecordTypes(),
            ),
        );
        $this->app->singleton(BlockedEmailDomainRepository::class);
        $this->app->singleton(EmailAdmissionPolicy::class);
        $this->app->bind(PublicEmailDomain::class);
    }

    protected function registerResponseBindings(): void
    {
        $this->app->bind(
            \Laravel\Fortify\Contracts\LoginResponse::class,
            LoginResponse::class,
        );
        $this->app->bind(
            \Laravel\Fortify\Contracts\LogoutResponse::class,
            LogoutResponse::class,
        );
        $this->app->bind(
            \Laravel\Fortify\Contracts\PasswordResetResponse::class,
            PasswordResetResponse::class,
        );
        $this->app->bind(
            \Laravel\Fortify\Contracts\RegisterResponse::class,
            RegisterResponse::class,
        );
        $this->app->bind(
            \Laravel\Fortify\Contracts\TwoFactorLoginResponse::class,
            TwoFactorLoginResponse::class,
        );
        $this->app->bind(
            \Laravel\Fortify\Contracts\VerifyEmailResponse::class,
            VerifyEmailResponse::class,
        );
    }
}
