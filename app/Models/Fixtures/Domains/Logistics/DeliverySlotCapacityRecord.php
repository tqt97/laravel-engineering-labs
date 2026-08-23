<?php

namespace App\Models\Fixtures\Domains\Logistics;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Factories\Factory;
use Database\Factories\Domains\Logistics\DeliverySlotCapacityRecordFactory;
use Illuminate\Database\Eloquent\Model;

final class DeliverySlotCapacityRecord extends Model
{
    use HasFactory;
    protected $table = 'lab_domain_delivery_slot_capacity';
    protected $guarded = [];
    protected static function newFactory(): Factory { return DeliverySlotCapacityRecordFactory::new(); }
    protected function casts(): array { return ['context' => 'array', 'effective_at' => 'datetime']; }
}
