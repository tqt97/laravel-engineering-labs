<?php

namespace App\Models\Fixtures\Domains\Saas;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Factories\Factory;
use Database\Factories\Domains\Saas\SubscriptionSeatLimitRecordFactory;
use Illuminate\Database\Eloquent\Model;

final class SubscriptionSeatLimitRecord extends Model
{
    use HasFactory;
    protected $table = 'lab_domain_subscription_seat_limit';
    protected $guarded = [];
    protected static function newFactory(): Factory { return SubscriptionSeatLimitRecordFactory::new(); }
    protected function casts(): array { return ['context' => 'array', 'effective_at' => 'datetime']; }
}
