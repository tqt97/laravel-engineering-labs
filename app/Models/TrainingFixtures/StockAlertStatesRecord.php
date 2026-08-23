<?php

namespace App\Models\TrainingFixtures;

use Database\Factories\TrainingFixtures\StockAlertStatesRecordFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

final class StockAlertStatesRecord extends Model
{
    /** @use HasFactory<StockAlertStatesRecordFactory> */
    use HasFactory;

    protected $table = 'stock_alert_states';
    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'below_threshold' => 'boolean',
            'last_alerted_at' => 'datetime',
        ];
    }
}
