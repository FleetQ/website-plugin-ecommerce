<?php

namespace FleetQ\EcommercePlugin;

use App\Providers\FleetPluginServiceProvider;
use FleetQ\EcommercePlugin\Mcp\Tools\EcommerceProductCreateTool;
use FleetQ\EcommercePlugin\Mcp\Tools\EcommerceProductListTool;
use FleetQ\EcommercePlugin\Mcp\Tools\EcommerceProductUpdateTool;
use FleetQ\EcommercePlugin\Mcp\Tools\EcommerceSettingsGetTool;
use FleetQ\EcommercePlugin\Mcp\Tools\EcommerceSettingsUpdateTool;
use FleetQ\EcommercePlugin\Services\EcommerceSettingsService;
use FleetQ\PluginSdk\Contracts\FleetPlugin;

class EcommercePluginServiceProvider extends FleetPluginServiceProvider
{
    protected array $mcpTools = [
        EcommerceProductListTool::class,
        EcommerceProductCreateTool::class,
        EcommerceProductUpdateTool::class,
        EcommerceSettingsGetTool::class,
        EcommerceSettingsUpdateTool::class,
    ];

    protected array $livewire = [
        'fleetq-ecommerce' => 'FleetQ\EcommercePlugin\Livewire',
    ];

    protected function createPlugin(): FleetPlugin
    {
        return new EcommerceWebsitePlugin();
    }

    public function register(): void
    {
        parent::register();

        $this->app->singleton(EcommerceSettingsService::class);
    }

    protected function bootAddon(): void
    {
        $this->loadRoutesFrom(__DIR__.'/routes.php');

        $this->loadViewsFrom(
            __DIR__.'/resources/views',
            'fleetq-ecommerce',
        );
    }
}
