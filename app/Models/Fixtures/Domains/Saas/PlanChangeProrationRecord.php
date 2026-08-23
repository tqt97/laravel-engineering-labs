<?php

namespace App\Models\Fixtures\Domains\Saas;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

final class PlanChangeProrationRecord extends Model
{
    use HasFactory;
    protected $table = 'lab_domain_plan_change_proration';
    protected $guarded = [];
    protected function casts(): array { return ['context' => 'array', 'effective_at' => 'datetime']; }
}
