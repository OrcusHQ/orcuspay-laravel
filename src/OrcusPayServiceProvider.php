<?php

namespace OrcusPay\Laravel;

use Illuminate\Support\ServiceProvider;
use OrcusPay\OrcusPayClient;

final class OrcusPayServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__ . '/../config/orcuspay.php', 'orcuspay');

        $this->app->singleton(OrcusPayClient::class, function () {
            $config = $this->app['config']->get('orcuspay');

            return new OrcusPayClient(
                (string) $config['access_key'],
                (string) $config['secret_key'],
                [
                    'api_url' => $config['api_url'],
                    'timeout' => $config['timeout'],
                ],
            );
        });

        $this->app->alias(OrcusPayClient::class, 'orcuspay');
    }

    public function boot(): void
    {
        $this->publishes([
            __DIR__ . '/../config/orcuspay.php' => config_path('orcuspay.php'),
        ], 'orcuspay-config');
    }
}
