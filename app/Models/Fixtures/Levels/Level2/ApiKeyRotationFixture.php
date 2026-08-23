<?php

namespace App\Models\Fixtures\Levels\Level2;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

final class ApiKeyRotationFixture extends Model
{
    use HasFactory;
    protected $table = 'lab_api_key_rotation';
    protected $guarded = [];
    protected static function newFactory(): \Database\Factories\Levels\Level2\ApiKeyRotationFactory { return \Database\Factories\Levels\Level2\ApiKeyRotationFactory::new(); }
}
