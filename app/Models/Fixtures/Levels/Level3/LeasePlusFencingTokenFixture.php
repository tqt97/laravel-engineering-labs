<?php

namespace App\Models\Fixtures\Levels\Level3;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

final class LeasePlusFencingTokenFixture extends Model
{
    use HasFactory;
    protected $table = 'lab_lease_plus_fencing_token';
    protected $guarded = [];
    protected static function newFactory(): \Database\Factories\Levels\Level3\LeasePlusFencingTokenFactory { return \Database\Factories\Levels\Level3\LeasePlusFencingTokenFactory::new(); }
}
