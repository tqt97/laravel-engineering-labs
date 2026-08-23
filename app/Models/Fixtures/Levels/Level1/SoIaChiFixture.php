<?php

namespace App\Models\Fixtures\Levels\Level1;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

final class SoIaChiFixture extends Model
{
    use HasFactory;
    protected $table = 'lab_so_ia_chi';
    protected $guarded = [];
    protected static function newFactory(): \Database\Factories\Levels\Level1\SoIaChiFactory { return \Database\Factories\Levels\Level1\SoIaChiFactory::new(); }
}
