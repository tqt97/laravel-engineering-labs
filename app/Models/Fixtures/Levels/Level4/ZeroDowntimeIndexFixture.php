<?php

namespace App\Models\Fixtures\Levels\Level4;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

final class ZeroDowntimeIndexFixture extends Model
{
    use HasFactory;
    protected $table = 'lab_zero_downtime_index';
    protected $guarded = [];
    protected static function newFactory(): \Database\Factories\Levels\Level4\ZeroDowntimeIndexFactory { return \Database\Factories\Levels\Level4\ZeroDowntimeIndexFactory::new(); }
}
