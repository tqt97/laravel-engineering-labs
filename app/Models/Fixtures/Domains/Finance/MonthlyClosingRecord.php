<?php

namespace App\Models\Fixtures\Domains\Finance;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Factories\Factory;
use Database\Factories\Domains\Finance\MonthlyClosingRecordFactory;
use Illuminate\Database\Eloquent\Model;

final class MonthlyClosingRecord extends Model
{
    use HasFactory;
    protected $table = 'lab_domain_monthly_closing';
    protected $guarded = [];
    protected static function newFactory(): Factory { return MonthlyClosingRecordFactory::new(); }
    protected function casts(): array { return ['context' => 'array', 'effective_at' => 'datetime']; }
}
