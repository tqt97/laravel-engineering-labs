<?php

namespace App\Models\Fixtures\Levels\Level4;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

final class Uuidv7SnowflakeIdsFixture extends Model
{
    use HasFactory;
    protected $table = 'lab_uuidv7_snowflake_ids';
    protected $guarded = [];
    protected static function newFactory(): \Database\Factories\Levels\Level4\Uuidv7SnowflakeIdsFactory { return \Database\Factories\Levels\Level4\Uuidv7SnowflakeIdsFactory::new(); }
}
