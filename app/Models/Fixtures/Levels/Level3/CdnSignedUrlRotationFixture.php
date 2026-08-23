<?php

namespace App\Models\Fixtures\Levels\Level3;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

final class CdnSignedUrlRotationFixture extends Model
{
    use HasFactory;
    protected $table = 'lab_cdn_signed_url_rotation';
    protected $guarded = [];
    protected static function newFactory(): \Database\Factories\Levels\Level3\CdnSignedUrlRotationFactory { return \Database\Factories\Levels\Level3\CdnSignedUrlRotationFactory::new(); }
}
