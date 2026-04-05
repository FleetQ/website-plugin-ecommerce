<?php

namespace FleetQ\EcommercePlugin;

use FleetQ\PluginSdk\Contracts\FleetPlugin;
use FleetQ\PluginSdk\Contracts\HasPluginSettings;
use FleetQ\PluginSdk\Contracts\WebsiteBlockProvider;

class EcommerceWebsitePlugin implements FleetPlugin, WebsiteBlockProvider, HasPluginSettings
{
    public function getId(): string
    {
        return 'website-ecommerce';
    }

    public function getName(): string
    {
        return 'Website E-commerce';
    }

    public function getVersion(): string
    {
        return '1.0.0';
    }

    public function register(): void {}

    public function boot(): void {}

    public function settingsComponent(): string
    {
        return \FleetQ\EcommercePlugin\Livewire\EcommerceSettings::class;
    }

    public function getBlocks(): array
    {
        return [
            'fleetq-product-grid' => [
                'label'    => 'Product Grid (Dynamic)',
                'category' => 'E-commerce',
                'media'    => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="2" width="9" height="9" rx="1"/><rect x="13" y="2" width="9" height="9" rx="1"/><rect x="2" y="13" width="9" height="9" rx="1"/><rect x="13" y="13" width="9" height="9" rx="1"/></svg>',
                'content'  => '<section class="py-12 px-6 bg-white" data-fleetq-product-grid><div class="max-w-6xl mx-auto"><h2 class="text-3xl font-bold text-gray-900 mb-8 text-center">Our Products</h2><div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6" id="fleetq-products-container"><div class="animate-pulse rounded-xl overflow-hidden shadow-sm border border-gray-200"><div class="bg-gray-200 h-56"></div><div class="p-4"><div class="h-4 bg-gray-200 rounded mb-2"></div><div class="h-4 bg-gray-200 rounded w-2/3 mb-4"></div><div class="h-9 bg-gray-200 rounded"></div></div></div><div class="animate-pulse rounded-xl overflow-hidden shadow-sm border border-gray-200"><div class="bg-gray-200 h-56"></div><div class="p-4"><div class="h-4 bg-gray-200 rounded mb-2"></div><div class="h-4 bg-gray-200 rounded w-2/3 mb-4"></div><div class="h-9 bg-gray-200 rounded"></div></div></div><div class="animate-pulse rounded-xl overflow-hidden shadow-sm border border-gray-200"><div class="bg-gray-200 h-56"></div><div class="p-4"><div class="h-4 bg-gray-200 rounded mb-2"></div><div class="h-4 bg-gray-200 rounded w-2/3 mb-4"></div><div class="h-9 bg-gray-200 rounded"></div></div></div></div></div></section>',
            ],

            'fleetq-product-card' => [
                'label'    => 'Product Card (Static)',
                'category' => 'E-commerce',
                'media'    => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="2"/><path d="M3 9h18"/></svg>',
                'content'  => '<article class="rounded-xl overflow-hidden shadow-sm border border-gray-200 hover:shadow-md transition-shadow"><img src="https://placehold.co/400x300" alt="Product image" class="w-full h-56 object-cover"/><div class="p-4"><h3 class="text-lg font-semibold text-gray-900 mb-1">Product Name</h3><p class="text-gray-500 text-sm mb-3">Short product description goes here.</p><div class="flex items-center justify-between"><span class="text-xl font-bold text-gray-900">€29.99</span><button data-fleetq-checkout-btn data-product-slug="product-slug" class="px-4 py-2 bg-blue-600 text-white text-sm font-semibold rounded-lg hover:bg-blue-700">Buy Now</button></div></div></article>',
            ],

            'fleetq-product-detail' => [
                'label'    => 'Product Detail Hero',
                'category' => 'E-commerce',
                'media'    => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="2" width="20" height="14" rx="2"/><path d="M8 21h8M12 17v4"/></svg>',
                'content'  => '<section class="py-12 px-6 bg-white"><div class="max-w-5xl mx-auto flex flex-col md:flex-row gap-12 items-start"><div class="md:w-1/2"><img src="https://placehold.co/600x500" alt="Product" class="w-full rounded-2xl object-cover"/></div><div class="md:w-1/2"><span class="text-blue-600 text-sm font-semibold uppercase tracking-wider">Category</span><h1 class="text-3xl font-bold text-gray-900 mt-2 mb-4">Product Name</h1><p class="text-gray-600 leading-relaxed mb-6">Full product description. Explain the benefits, features, and why customers will love this product.</p><div class="flex items-center gap-4 mb-6"><span class="text-3xl font-bold text-gray-900">€49.99</span><span class="text-sm text-green-600 font-medium">✓ In stock</span></div><button data-fleetq-checkout-btn data-product-slug="product-slug" class="w-full py-3 bg-blue-600 text-white font-semibold rounded-xl hover:bg-blue-700 text-lg">Buy Now</button></div></div></section>',
            ],

            'fleetq-checkout-button' => [
                'label'    => 'Checkout Button',
                'category' => 'E-commerce',
                'media'    => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/></svg>',
                'content'  => '<div class="text-center py-4"><button data-fleetq-checkout-btn data-product-slug="product-slug" class="inline-flex items-center gap-2 px-8 py-3 bg-blue-600 text-white font-semibold rounded-xl hover:bg-blue-700 text-lg"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/></svg>Buy Now — €29.99</button></div>',
            ],

            'fleetq-cart-summary' => [
                'label'    => 'Cart Summary',
                'category' => 'E-commerce',
                'media'    => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 7H6a2 2 0 00-2 2v9a2 2 0 002 2h12a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"/></svg>',
                'content'  => '<div data-fleetq-cart class="fixed bottom-6 right-6 z-50"><button data-fleetq-cart-toggle class="relative w-14 h-14 bg-blue-600 text-white rounded-full shadow-lg hover:bg-blue-700 flex items-center justify-center"><svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/></svg><span data-fleetq-cart-count class="absolute -top-1 -right-1 w-5 h-5 bg-red-500 text-white text-xs font-bold rounded-full flex items-center justify-center hidden">0</span></button></div>',
            ],
        ];
    }

    public function getEditorScripts(): array
    {
        return [];
    }

    public function getEditorStyles(): array
    {
        return [];
    }
}
