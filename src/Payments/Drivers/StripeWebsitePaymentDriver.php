<?php

namespace FleetQ\EcommercePlugin\Payments\Drivers;

use FleetQ\PluginSdk\Payments\CheckoutResult;
use FleetQ\PluginSdk\Payments\WebsitePaymentDriver;
use Stripe\Checkout\Session;
use Stripe\Stripe;

class StripeWebsitePaymentDriver implements WebsitePaymentDriver
{
    public function __construct(
        private readonly ?string $secretKey,
        private readonly ?string $publishableKey,
    ) {}

    public function getDriverName(): string
    {
        return 'stripe';
    }

    public function getDisplayName(): string
    {
        return 'Stripe Checkout';
    }

    public function isConfigured(): bool
    {
        return ! empty($this->secretKey) && ! empty($this->publishableKey);
    }

    public function createCheckoutSession(array $lineItems, array $options): CheckoutResult
    {
        Stripe::setApiKey($this->secretKey);

        $stripeLineItems = array_map(fn ($item) => [
            'price_data' => [
                'currency'     => strtolower($item['currency']),
                'product_data' => [
                    'name'   => $item['name'],
                    'images' => isset($item['image']) ? [$item['image']] : [],
                ],
                'unit_amount'  => (int) $item['price'],
            ],
            'quantity' => (int) ($item['quantity'] ?? 1),
        ], $lineItems);

        $session = Session::create([
            'line_items'   => $stripeLineItems,
            'mode'         => 'payment',
            'success_url'  => $options['success_url'],
            'cancel_url'   => $options['cancel_url'],
            'metadata'     => $options['metadata'] ?? [],
        ]);

        return new CheckoutResult(
            checkoutUrl: $session->url,
            sessionId: $session->id,
            driver: $this->getDriverName(),
        );
    }

    public function getPublishableKey(): ?string
    {
        return $this->publishableKey;
    }
}
