<?php

namespace App\Models\Fixtures\Levels\Level3;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

final class MultiTenantNoisyNeighborFixture extends Model
{
    use HasFactory;
    protected $table = 'lab_multi_tenant_noisy_neighbor';
    protected $guarded = [];
    protected static function newFactory(): \Database\Factories\Levels\Level3\MultiTenantNoisyNeighborFactory { return \Database\Factories\Levels\Level3\MultiTenantNoisyNeighborFactory::new(); }
}
