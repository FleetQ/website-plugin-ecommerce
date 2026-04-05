<?php

namespace FleetQ\EcommercePlugin\Mcp\Tools;

use FleetQ\EcommercePlugin\Services\EcommerceSettingsService;
use Illuminate\Http\Request;
use Laravel\Mcp\Server\Tool;
use Laravel\Mcp\Server\Tool\Response;
use Laravel\Mcp\Server\Tool\Schema\JsonSchema;

class EcommerceSettingsUpdateTool extends Tool
{
    protected string $name = 'ecommerce_settings_update';

    protected string $description = 'Update the e-commerce payment settings for the current team.';

    public function schema(JsonSchema $schema): array
    {
        return [
            'driver'                  => $schema->string()->description('Payment driver: stripe or paddle.'),
            'stripe_publishable_key'  => $schema->string()->description('Stripe publishable key (pk_live_... or pk_test_...).'),
            'stripe_secret_key'       => $schema->string()->description('Stripe secret key (sk_live_... or sk_test_...).'),
            'paddle_vendor_id'        => $schema->string()->description('Paddle vendor ID.'),
            'paddle_vendor_auth_code' => $schema->string()->description('Paddle vendor auth code.'),
            'paddle_sandbox'          => $schema->boolean()->description('Use Paddle sandbox mode.'),
            'success_url'             => $schema->string()->description('Redirect URL after successful payment.'),
            'cancel_url'              => $schema->string()->description('Redirect URL when customer cancels checkout.'),
        ];
    }

    public function handle(Request $request): Response
    {
        $teamId = $request->attributes->get('team')->id;

        $updates = array_filter([
            'driver'                  => $request->input('driver'),
            'stripe_publishable_key'  => $request->input('stripe_publishable_key'),
            'stripe_secret_key'       => $request->input('stripe_secret_key'),
            'paddle_vendor_id'        => $request->input('paddle_vendor_id'),
            'paddle_vendor_auth_code' => $request->input('paddle_vendor_auth_code'),
            'paddle_sandbox'          => $request->has('paddle_sandbox') ? (bool) $request->input('paddle_sandbox') : null,
            'success_url'             => $request->input('success_url'),
            'cancel_url'              => $request->input('cancel_url'),
        ], fn ($v) => $v !== null);

        app(EcommerceSettingsService::class)->saveForTeam($teamId, $updates);

        return Response::text(json_encode(['updated' => true], JSON_PRETTY_PRINT));
    }
}
