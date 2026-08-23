<?php
namespace App\Models\DomainDepth\Marketplace;
use Database\Factories\DomainDepth\Marketplace\MarketplaceOrderRecordFactory;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
final class MarketplaceOrderRecord extends Model
{
    use HasFactory;
    protected $table = 'dd_exec_marketplace_orders';
    protected $guarded = [];
    protected function casts(): array { return ['snapshot' => 'array']; }
    protected static function newFactory(): Factory { return MarketplaceOrderRecordFactory::new(); }
}
