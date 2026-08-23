<?php

namespace App\Models\TrainingFixtures;

use Database\Factories\TrainingFixtures\CartItemsRecordFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

final class CartItemsRecord extends Model
{
    /** @use HasFactory<CartItemsRecordFactory> */
    use HasFactory;

    protected $table = 'cart_items';
    protected $guarded = [];

    protected function casts(): array
    {
        return [

        ];
    }
}
