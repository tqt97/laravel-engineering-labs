<?php

namespace App\Models\Fixtures\Levels\Level4;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

final class TenantShardingFixture extends Model
{
    use HasFactory;
    protected $table = 'lab_tenant_sharding';
    protected $guarded = [];
    protected static function newFactory(): \Database\Factories\Levels\Level4\TenantShardingFactory { return \Database\Factories\Levels\Level4\TenantShardingFactory::new(); }
}
