<?php

namespace FleetQ\EcommercePlugin\Mcp\Tools;

use FleetQ\EcommercePlugin\Services\EcommerceSettingsService;
use Illuminate\Http\Request;
use Laravel\Mcp\Server\Tool;
use Laravel\Mcp\Server\Tool\Response;
use Laravel\Mcp\Server\Tool\Schema\JsonSchema;

class EcommerceSettingsGetTool extends Tool
{
    protected string $name = 'ecommerce_settings_get';

    protected string $description = 'Get the e-commerce payment settings for the current team (payment driver, configured keys, redirect URLs). Secret keys are masked.';

    public function schema(JsonSchema $schema): array
    {
        return [];
    }

    public function handle(Request $request): Response
    {
        $teamId = $request->attributes->get('team')->id;
        $settings = app(EcommerceSettingsService::class)->getForTeam($teamId);

        // Mask sensitive keys
        if (! empty($settings['stripe_secret_key'])) {
            $settings['stripe_secret_key'] = '••••••••';
        }
        if (! empty($settings['paddle_vendor_auth_code'])) {
            $settings['paddle_vendor_auth_code'] = '••••••••';
        }

        return Response::text(json_encode($settings, JSON_PRETTY_PRINT));
    }
}
