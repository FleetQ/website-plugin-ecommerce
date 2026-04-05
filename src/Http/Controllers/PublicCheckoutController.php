<?php

namespace FleetQ\EcommercePlugin\Http\Controllers;

use App\Domain\Website\Enums\WebsitePageStatus;
use App\Domain\Website\Enums\WebsitePageType;
use App\Domain\Website\Models\Website;
use App\Domain\Website\Models\WebsitePage;
use FleetQ\EcommercePlugin\Payments\PaymentDriverFactory;
use FleetQ\EcommercePlugin\Services\EcommerceSettingsService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PublicCheckoutController
{
    public function __construct(
        private readonly EcommerceSettingsService $settings,
    ) {}

    public function __invoke(Request $request, string $slug): JsonResponse
    {
        $request->validate([
            'product_slug' => ['required', 'string'],
            'quantity'     => ['integer', 'min:1', 'max:99'],
        ]);

        $website = Website::withoutGlobalScopes()
            ->where('slug', $slug)
            ->firstOrFail();

        $page = WebsitePage::withoutGlobalScopes()
            ->where('website_id', $website->id)
            ->where('slug', $request->input('product_slug'))
            ->where('page_type', WebsitePageType::Product)
            ->where('status', WebsitePageStatus::Published)
            ->firstOrFail();

        $teamSettings = $this->settings->getForTeam($website->team_id);
        $driver = PaymentDriverFactory::make($teamSettings);

        if (! $driver->isConfigured()) {
            return response()->json(['error' => 'Payment is not configured for this store.'], 422);
        }

        $appUrl = rtrim(config('app.url', ''), '/');
        $successUrl = $teamSettings['success_url'] ?? "{$appUrl}/payment/success?session_id={CHECKOUT_SESSION_ID}";
        $cancelUrl = $teamSettings['cancel_url'] ?? $request->headers->get('referer', $appUrl);

        $result = $driver->createCheckoutSession(
            lineItems: [[
                'name'     => $page->title,
                'price'    => (int) ($page->meta['price'] ?? 0),
                'currency' => $page->meta['currency'] ?? 'eur',
                'quantity' => (int) ($request->input('quantity', 1)),
                'image'    => $page->meta['images'][0] ?? null,
            ]],
            options: [
                'success_url' => $successUrl,
                'cancel_url'  => $cancelUrl,
                'metadata'    => [
                    'website_id'   => $website->id,
                    'page_id'      => $page->id,
                    'team_id'      => $website->team_id,
                ],
            ]
        );

        return response()->json([
            'checkout_url' => $result->checkoutUrl,
            'session_id'   => $result->sessionId,
            'driver'       => $result->driver,
        ]);
    }
}
