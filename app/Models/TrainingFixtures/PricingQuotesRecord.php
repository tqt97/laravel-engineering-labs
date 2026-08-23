<?php

namespace App\Models\TrainingFixtures;

use Database\Factories\TrainingFixtures\PricingQuotesRecordFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

final class PricingQuotesRecord extends Model
{
    /** @use HasFactory<PricingQuotesRecordFactory> */
    use HasFactory;

    protected $table = 'pricing_quotes';
    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'breakdown' => 'array',
        ];
    }
}
