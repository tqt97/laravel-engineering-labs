<?php

namespace App\Models\TrainingFixtures;

use Database\Factories\TrainingFixtures\PromotionsRecordFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

final class PromotionsRecord extends Model
{
    /** @use HasFactory<PromotionsRecordFactory> */
    use HasFactory;

    protected $table = 'promotions';
    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'starts_at' => 'datetime',
            'ends_at' => 'datetime',
            'active' => 'boolean',
        ];
    }
}
