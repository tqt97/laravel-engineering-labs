<?php

namespace App\Models\Fixtures\Domains\Saas;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

final class UsageMeteringRecord extends Model
{
    use HasFactory;
    protected $table = 'lab_domain_usage_metering';
    protected $guarded = [];
    protected function casts(): array { return ['context' => 'array', 'effective_at' => 'datetime']; }
}
