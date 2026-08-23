<?php
namespace App\Models\DomainDepth\Ecommerce;
use Database\Factories\DomainDepth\Ecommerce\OrderRecordFactory;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
final class OrderRecord extends Model
{
    use HasFactory;
    protected $table = 'dd_exec_ecommerce_orders';
    protected $guarded = [];
    protected function casts(): array { return ['snapshot' => 'array']; }
    protected static function newFactory(): Factory { return OrderRecordFactory::new(); }
}
