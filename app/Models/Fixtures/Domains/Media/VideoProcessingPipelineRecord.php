<?php

namespace App\Models\Fixtures\Domains\Media;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Factories\Factory;
use Database\Factories\Domains\Media\VideoProcessingPipelineRecordFactory;
use Illuminate\Database\Eloquent\Model;

final class VideoProcessingPipelineRecord extends Model
{
    use HasFactory;
    protected $table = 'lab_domain_video_processing_pipeline';
    protected $guarded = [];
    protected static function newFactory(): Factory { return VideoProcessingPipelineRecordFactory::new(); }
    protected function casts(): array { return ['context' => 'array', 'effective_at' => 'datetime']; }
}
