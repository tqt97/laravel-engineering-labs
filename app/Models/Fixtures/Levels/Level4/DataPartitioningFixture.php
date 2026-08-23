<?php

namespace App\Models\Fixtures\Levels\Level4;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

final class DataPartitioningFixture extends Model
{
    use HasFactory;
    protected $table = 'lab_data_partitioning';
    protected $guarded = [];
    protected static function newFactory(): \Database\Factories\Levels\Level4\DataPartitioningFactory { return \Database\Factories\Levels\Level4\DataPartitioningFactory::new(); }
}
