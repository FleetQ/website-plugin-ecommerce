<?php

namespace FleetQ\EcommercePlugin\Payments;

use FleetQ\EcommercePlugin\Payments\Drivers\PaddleWebsitePaymentDriver;
use FleetQ\EcommercePlugin\Payments\Drivers\StripeWebsitePaymentDriver;
use FleetQ\PluginSdk\Payments\WebsitePaymentDriver;

class PaymentDriverFactory
{
    /**
     * Resolve the active payment driver for a team from their stored settings.
     *
     * @param  array{driver?: string, stripe_secret_key?: string, stripe_publishable_key?: string, paddle_vendor_id?: string, paddle_vendor_auth_code?: string, paddle_sandbox?: bool}  $settings
     */
    public static function make(array $settings): WebsitePaymentDriver
    {
        return match ($settings['driver'] ?? 'stripe') {
            'paddle' => new PaddleWebsitePaymentDriver(
                vendorId: $settings['paddle_vendor_id'] ?? null,
                vendorAuthCode: $settings['paddle_vendor_auth_code'] ?? null,
                sandbox: (bool) ($settings['paddle_sandbox'] ?? false),
            ),
            default => new StripeWebsitePaymentDriver(
                secretKey: $settings['stripe_secret_key'] ?? null,
                publishableKey: $settings['stripe_publishable_key'] ?? null,
            ),
        };
    }

    /**
     * @return list<array{driver: string, label: string}>
     */
    public static function availableDrivers(): array
    {
        return [
            ['driver' => 'stripe', 'label' => 'Stripe Checkout'],
            ['driver' => 'paddle', 'label' => 'Paddle (PayPal, Apple Pay, Cards)'],
        ];
    }
}
