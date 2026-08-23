<?php

namespace App\Models\Fixtures\Levels\Level4;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

final class SecretRotationPlatformFixture extends Model
{
    use HasFactory;
    protected $table = 'lab_secret_rotation_platform';
    protected $guarded = [];
    protected static function newFactory(): \Database\Factories\Levels\Level4\SecretRotationPlatformFactory { return \Database\Factories\Levels\Level4\SecretRotationPlatformFactory::new(); }
}
