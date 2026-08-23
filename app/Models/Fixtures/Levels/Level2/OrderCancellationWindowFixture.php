<?php

namespace App\Models\Fixtures\Levels\Level2;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

final class OrderCancellationWindowFixture extends Model
{
    use HasFactory;
    protected $table = 'lab_order_cancellation_window';
    protected $guarded = [];
    protected static function newFactory(): \Database\Factories\Levels\Level2\OrderCancellationWindowFactory { return \Database\Factories\Levels\Level2\OrderCancellationWindowFactory::new(); }
}
