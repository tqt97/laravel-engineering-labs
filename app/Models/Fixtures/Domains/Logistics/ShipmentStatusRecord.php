<?php

namespace App\Models\Fixtures\Domains\Logistics;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Factories\Factory;
use Database\Factories\Domains\Logistics\ShipmentStatusRecordFactory;
use Illuminate\Database\Eloquent\Model;

final class ShipmentStatusRecord extends Model
{
    use HasFactory;
    protected $table = 'lab_domain_shipment_status';
    protected $guarded = [];
    protected static function newFactory(): Factory { return ShipmentStatusRecordFactory::new(); }
    protected function casts(): array { return ['context' => 'array', 'effective_at' => 'datetime']; }
}
