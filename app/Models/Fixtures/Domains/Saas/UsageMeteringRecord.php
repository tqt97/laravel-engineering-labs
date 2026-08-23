<?php

namespace App\Models\Fixtures\Domains\Saas;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Factories\Factory;
use Database\Factories\Domains\Saas\UsageMeteringRecordFactory;
use Illuminate\Database\Eloquent\Model;

final class UsageMeteringRecord extends Model
{
    use HasFactory;
    protected $table = 'lab_domain_usage_metering';
    protected $guarded = [];
    protected static function newFactory(): Factory { return UsageMeteringRecordFactory::new(); }
    protected function casts(): array { return ['context' => 'array', 'effective_at' => 'datetime']; }
}
