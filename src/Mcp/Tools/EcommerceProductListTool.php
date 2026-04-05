<?php

namespace FleetQ\EcommercePlugin\Mcp\Tools;

use App\Domain\Website\Enums\WebsitePageType;
use App\Domain\Website\Models\Website;
use App\Domain\Website\Models\WebsitePage;
use Illuminate\Http\Request;
use Laravel\Mcp\Server\Tool;
use Laravel\Mcp\Server\Tool\Response;
use Laravel\Mcp\Server\Tool\Schema\JsonSchema;

class EcommerceProductListTool extends Tool
{
    protected string $name = 'ecommerce_product_list';

    protected string $description = 'List all product pages for a website. Returns product slugs, titles, prices, stock status, and metadata.';

    public function schema(JsonSchema $schema): array
    {
        return [
            'website_slug' => $schema->string()->description('The website slug to list products for.'),
        ];
    }

    public function handle(Request $request): Response
    {
        $websiteSlug = $request->input('website_slug');

        $website = Website::where('slug', $websiteSlug)->firstOrFail();

        $products = WebsitePage::where('website_id', $website->id)
            ->where('page_type', WebsitePageType::Product)
            ->orderBy('sort_order')
            ->get()
            ->map(fn (WebsitePage $page) => [
                'id'       => $page->id,
                'slug'     => $page->slug,
                'title'    => $page->title,
                'status'   => $page->status->value,
                'price'    => $page->meta['price'] ?? null,
                'currency' => $page->meta['currency'] ?? 'eur',
                'in_stock' => $page->meta['in_stock'] ?? true,
                'sku'      => $page->meta['sku'] ?? null,
            ]);

        return Response::text(json_encode(['products' => $products], JSON_PRETTY_PRINT));
    }
}
