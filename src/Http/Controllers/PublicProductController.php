<?php

namespace FleetQ\EcommercePlugin\Http\Controllers;

use App\Domain\Website\Enums\WebsitePageStatus;
use App\Domain\Website\Enums\WebsitePageType;
use App\Domain\Website\Models\Website;
use App\Domain\Website\Models\WebsitePage;
use Illuminate\Http\JsonResponse;

class PublicProductController
{
    public function index(string $slug): JsonResponse
    {
        $website = Website::withoutGlobalScopes()
            ->where('slug', $slug)
            ->firstOrFail();

        $products = WebsitePage::withoutGlobalScopes()
            ->where('website_id', $website->id)
            ->where('page_type', WebsitePageType::Product)
            ->where('status', WebsitePageStatus::Published)
            ->orderBy('sort_order')
            ->get()
            ->map(fn (WebsitePage $page) => [
                'slug'        => $page->slug,
                'title'       => $page->title,
                'price'       => $page->meta['price'] ?? null,
                'currency'    => $page->meta['currency'] ?? 'eur',
                'in_stock'    => $page->meta['in_stock'] ?? true,
                'sku'         => $page->meta['sku'] ?? null,
                'images'      => $page->meta['images'] ?? [],
                'description' => $page->meta['description'] ?? null,
            ]);

        return response()->json(['data' => $products]);
    }

    public function show(string $slug, string $productSlug): JsonResponse
    {
        $website = Website::withoutGlobalScopes()
            ->where('slug', $slug)
            ->firstOrFail();

        $page = WebsitePage::withoutGlobalScopes()
            ->where('website_id', $website->id)
            ->where('slug', $productSlug)
            ->where('page_type', WebsitePageType::Product)
            ->where('status', WebsitePageStatus::Published)
            ->firstOrFail();

        return response()->json([
            'data' => [
                'slug'             => $page->slug,
                'title'            => $page->title,
                'price'            => $page->meta['price'] ?? null,
                'currency'         => $page->meta['currency'] ?? 'eur',
                'in_stock'         => $page->meta['in_stock'] ?? true,
                'sku'              => $page->meta['sku'] ?? null,
                'images'           => $page->meta['images'] ?? [],
                'description'      => $page->meta['description'] ?? null,
                'stripe_price_id'  => $page->meta['stripe_price_id'] ?? null,
            ],
        ]);
    }
}
