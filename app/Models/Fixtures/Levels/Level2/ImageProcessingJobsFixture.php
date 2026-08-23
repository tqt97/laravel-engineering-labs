<?php

namespace App\Models\Fixtures\Levels\Level2;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

final class ImageProcessingJobsFixture extends Model
{
    use HasFactory;
    protected $table = 'lab_image_processing_jobs';
    protected $guarded = [];
    protected static function newFactory(): \Database\Factories\Levels\Level2\ImageProcessingJobsFactory { return \Database\Factories\Levels\Level2\ImageProcessingJobsFactory::new(); }
}
