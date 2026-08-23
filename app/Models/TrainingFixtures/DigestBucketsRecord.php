<?php

namespace App\Models\TrainingFixtures;

use Database\Factories\TrainingFixtures\DigestBucketsRecordFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

final class DigestBucketsRecord extends Model
{
    /** @use HasFactory<DigestBucketsRecordFactory> */
    use HasFactory;

    protected $table = 'digest_buckets';
    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'window_start' => 'datetime',
            'window_end' => 'datetime',
        ];
    }
}
