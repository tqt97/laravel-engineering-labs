<?php

namespace App\Models\TrainingFixtures;

use Database\Factories\TrainingFixtures\CartsRecordFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

final class CartsRecord extends Model
{
    /** @use HasFactory<CartsRecordFactory> */
    use HasFactory;

    protected $table = 'carts';
    protected $guarded = [];

    protected function casts(): array
    {
        return [

        ];
    }
}
