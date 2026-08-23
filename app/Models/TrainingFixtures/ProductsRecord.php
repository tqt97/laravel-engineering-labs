<?php

namespace App\Models\TrainingFixtures;

use Database\Factories\TrainingFixtures\ProductsRecordFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

final class ProductsRecord extends Model
{
    /** @use HasFactory<ProductsRecordFactory> */
    use HasFactory;

    protected $table = 'products';
    protected $guarded = [];

    protected function casts(): array
    {
        return [

        ];
    }
}
