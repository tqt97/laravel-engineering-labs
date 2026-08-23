<?php

namespace App\Models\Fixtures\Levels\Level4;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

final class CqrsReadModelFixture extends Model
{
    use HasFactory;
    protected $table = 'lab_cqrs_read_model';
    protected $guarded = [];
    protected static function newFactory(): \Database\Factories\Levels\Level4\CqrsReadModelFactory { return \Database\Factories\Levels\Level4\CqrsReadModelFactory::new(); }
}
