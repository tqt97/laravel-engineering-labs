<?php

namespace App\Labs\DomainDepth;

final class EcommerceJourneyLab extends AbstractDomainJourneyLab
{
    protected string $key = 'domain-depth-ecommerce';
    protected string $title = 'Ecommerce Journey';
    protected string $summary = 'Catalog, pricing, cart, inventory và fulfillment phải thống nhất snapshot/state.';
    protected string $invariant = 'Không oversell; checkout dùng giá đã xác nhận; fulfillment idempotent.';
    protected array $stages = [
        'Product Variant Stock',
        'Product Price History',
        'Cart Price Refresh',
        'Order Split Fulfillment'
    ];
}
