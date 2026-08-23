<?php

namespace App\Models\Labs;

use Database\Factories\Labs\CartRecordFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

final class CartRecord extends Model
{
    /** @use HasFactory<CartRecordFactory> */
    use HasFactory;

    protected $table = 'lab_carts';

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'expires_at' => 'datetime',
            'revalidated_at' => 'datetime',
        ];
    }
}
