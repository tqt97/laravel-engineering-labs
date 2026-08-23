<?php

namespace App\Models\Fixtures\Levels\Level3;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

final class EventSchemaVersioningFixture extends Model
{
    use HasFactory;
    protected $table = 'lab_event_schema_versioning';
    protected $guarded = [];
    protected static function newFactory(): \Database\Factories\Levels\Level3\EventSchemaVersioningFactory { return \Database\Factories\Levels\Level3\EventSchemaVersioningFactory::new(); }
}
