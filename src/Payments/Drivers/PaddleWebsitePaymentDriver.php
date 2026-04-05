<?php

namespace FleetQ\EcommercePlugin\Payments\Drivers;

use FleetQ\PluginSdk\Payments\CheckoutResult;
use FleetQ\PluginSdk\Payments\WebsitePaymentDriver;

/**
 * Paddle Checkout driver — supports PayPal, Apple Pay, Google Pay, and cards.
 *
 * @todo Full implementation in a future release.
 *       Paddle provides its own JS overlay checkout (no redirect needed).
 */
class PaddleWebsitePaymentDriver implements WebsitePaymentDriver
{
    public function __construct(
        private readonly ?string $vendorId,
        private readonly ?string $vendorAuthCode,
        private readonly bool $sandbox = false,
    ) {}

    public function getDriverName(): string
    {
        return 'paddle';
    }

    public function getDisplayName(): string
    {
        return 'Paddle (PayPal, Apple Pay, Cards)';
    }

    public function isConfigured(): bool
    {
        return ! empty($this->vendorId) && ! empty($this->vendorAuthCode);
    }

    public function createCheckoutSession(array $lineItems, array $options): CheckoutResult
    {
        // Paddle uses a JS overlay — the checkout URL points to the Paddle checkout page
        // with product price IDs. Full implementation pending paddle/paddle-php SDK.
        throw new \RuntimeException('Paddle driver is not yet fully implemented. Please use the Stripe driver for now.');
    }

    public function getPublishableKey(): ?string
    {
        return $this->vendorId;
    }
}
