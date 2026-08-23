<?php

namespace App\Models\Fixtures\Domains\Marketplace;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

final class CommissionCalculationRecord extends Model
{
    use HasFactory;
    protected $table = 'lab_domain_commission_calculation';
    protected $guarded = [];
    protected function casts(): array { return ['context' => 'array', 'effective_at' => 'datetime']; }
}
