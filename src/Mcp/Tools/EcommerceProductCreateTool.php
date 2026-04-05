<?php

namespace FleetQ\EcommercePlugin\Mcp\Tools;

use App\Domain\Website\Actions\CreateWebsitePageAction;
use App\Domain\Website\Enums\WebsitePageType;
use App\Domain\Website\Models\Website;
use Illuminate\Http\Request;
use Laravel\Mcp\Server\Tool;
use Laravel\Mcp\Server\Tool\Response;
use Laravel\Mcp\Server\Tool\Schema\JsonSchema;

class EcommerceProductCreateTool extends Tool
{
    protected string $name = 'ecommerce_product_create';

    protected string $description = 'Create a new product page on a website. Product data (price, images, SKU) is stored in the page meta.';

    public function schema(JsonSchema $schema): array
    {
        return [
            'website_slug' => $schema->string()->description('The website slug.'),
            'title'        => $schema->string()->description('Product title.'),
            'slug'         => $schema->string()->description('URL slug for the product page (e.g. "blue-widget").'),
            'price'        => $schema->number()->description('Price in cents (e.g. 2999 = €29.99).'),
            'currency'     => $schema->string()->description('ISO currency code (default: eur).'),
            'sku'          => $schema->string()->description('Optional SKU / product code.'),
            'description'  => $schema->string()->description('Short product description (used as SEO meta description).'),
            'in_stock'     => $schema->boolean()->description('Whether the product is in stock (default: true).'),
            'images'       => $schema->array()->description('Optional list of image URLs.'),
        ];
    }

    public function handle(Request $request): Response
    {
        $website = Website::where('slug', $request->input('website_slug'))->firstOrFail();

        $page = app(CreateWebsitePageAction::class)->execute($website, [
            'title'     => $request->input('title'),
            'slug'      => $request->input('slug'),
            'page_type' => WebsitePageType::Product,
            'meta'      => [
                'price'       => (int) $request->input('price', 0),
                'currency'    => $request->input('currency', 'eur'),
                'sku'         => $request->input('sku'),
                'description' => $request->input('description'),
                'in_stock'    => (bool) $request->input('in_stock', true),
                'images'      => (array) $request->input('images', []),
            ],
        ]);

        return Response::text(json_encode([
            'id'    => $page->id,
            'slug'  => $page->slug,
            'title' => $page->title,
        ], JSON_PRETTY_PRINT));
    }
}
