<?php

namespace App\Models\Fixtures\Domains\Marketplace;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Factories\Factory;
use Database\Factories\Domains\Marketplace\CommissionCalculationRecordFactory;
use Illuminate\Database\Eloquent\Model;

final class CommissionCalculationRecord extends Model
{
    use HasFactory;
    protected $table = 'lab_domain_commission_calculation';
    protected $guarded = [];
    protected static function newFactory(): Factory { return CommissionCalculationRecordFactory::new(); }
    protected function casts(): array { return ['context' => 'array', 'effective_at' => 'datetime']; }
}
