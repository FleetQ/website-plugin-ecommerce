<?php

namespace FleetQ\EcommercePlugin\Mcp\Tools;

use App\Domain\Website\Enums\WebsitePageType;
use App\Domain\Website\Models\Website;
use App\Domain\Website\Models\WebsitePage;
use Illuminate\Http\Request;
use Laravel\Mcp\Server\Tool;
use Laravel\Mcp\Server\Tool\Response;
use Laravel\Mcp\Server\Tool\Schema\JsonSchema;

class EcommerceProductUpdateTool extends Tool
{
    protected string $name = 'ecommerce_product_update';

    protected string $description = 'Update product meta for an existing product page (price, stock, images, SKU, Stripe price ID).';

    public function schema(JsonSchema $schema): array
    {
        return [
            'website_slug'    => $schema->string()->description('The website slug.'),
            'product_slug'    => $schema->string()->description('The product page slug.'),
            'price'           => $schema->number()->description('Price in cents.'),
            'currency'        => $schema->string()->description('ISO currency code.'),
            'in_stock'        => $schema->boolean()->description('Whether the product is in stock.'),
            'sku'             => $schema->string()->description('SKU / product code.'),
            'images'          => $schema->array()->description('Image URLs.'),
            'stripe_price_id' => $schema->string()->description('Stripe Price ID (e.g. price_xxx) for pre-created Stripe products.'),
            'description'     => $schema->string()->description('Product description.'),
        ];
    }

    public function handle(Request $request): Response
    {
        $website = Website::where('slug', $request->input('website_slug'))->firstOrFail();

        $page = WebsitePage::where('website_id', $website->id)
            ->where('slug', $request->input('product_slug'))
            ->where('page_type', WebsitePageType::Product)
            ->firstOrFail();

        $meta = array_merge($page->meta ?? [], array_filter([
            'price'           => $request->has('price') ? (int) $request->input('price') : null,
            'currency'        => $request->input('currency'),
            'in_stock'        => $request->has('in_stock') ? (bool) $request->input('in_stock') : null,
            'sku'             => $request->input('sku'),
            'images'          => $request->input('images'),
            'stripe_price_id' => $request->input('stripe_price_id'),
            'description'     => $request->input('description'),
        ], fn ($v) => $v !== null));

        $page->update(['meta' => $meta]);

        return Response::text(json_encode(['updated' => true, 'id' => $page->id], JSON_PRETTY_PRINT));
    }
}
