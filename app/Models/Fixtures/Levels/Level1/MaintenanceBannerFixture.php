<?php

namespace App\Models\Fixtures\Levels\Level1;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

final class MaintenanceBannerFixture extends Model
{
    use HasFactory;
    protected $table = 'lab_maintenance_banner';
    protected $guarded = [];
    protected static function newFactory(): \Database\Factories\Levels\Level1\MaintenanceBannerFactory { return \Database\Factories\Levels\Level1\MaintenanceBannerFactory::new(); }
}
