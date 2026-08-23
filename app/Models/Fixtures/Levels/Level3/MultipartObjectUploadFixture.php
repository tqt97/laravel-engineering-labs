<?php

namespace App\Models\Fixtures\Levels\Level3;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

final class MultipartObjectUploadFixture extends Model
{
    use HasFactory;
    protected $table = 'lab_multipart_object_upload';
    protected $guarded = [];
    protected static function newFactory(): \Database\Factories\Levels\Level3\MultipartObjectUploadFactory { return \Database\Factories\Levels\Level3\MultipartObjectUploadFactory::new(); }
}
