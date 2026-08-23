<?php

namespace App\Models\Fixtures\Levels\Level3;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

final class OutboxCleanupFixture extends Model
{
    use HasFactory;
    protected $table = 'lab_outbox_cleanup';
    protected $guarded = [];
    protected static function newFactory(): \Database\Factories\Levels\Level3\OutboxCleanupFactory { return \Database\Factories\Levels\Level3\OutboxCleanupFactory::new(); }
}
