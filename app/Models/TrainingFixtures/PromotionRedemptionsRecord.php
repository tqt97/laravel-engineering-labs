<?php

namespace App\Models\TrainingFixtures;

use Database\Factories\TrainingFixtures\PromotionRedemptionsRecordFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

final class PromotionRedemptionsRecord extends Model
{
    /** @use HasFactory<PromotionRedemptionsRecordFactory> */
    use HasFactory;

    protected $table = 'promotion_redemptions';
    protected $guarded = [];

    protected function casts(): array
    {
        return [

        ];
    }
}
