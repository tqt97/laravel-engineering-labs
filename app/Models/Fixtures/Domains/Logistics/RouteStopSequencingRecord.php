<?php

namespace App\Models\Fixtures\Domains\Logistics;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Factories\Factory;
use Database\Factories\Domains\Logistics\RouteStopSequencingRecordFactory;
use Illuminate\Database\Eloquent\Model;

final class RouteStopSequencingRecord extends Model
{
    use HasFactory;
    protected $table = 'lab_domain_route_stop_sequencing';
    protected $guarded = [];
    protected static function newFactory(): Factory { return RouteStopSequencingRecordFactory::new(); }
    protected function casts(): array { return ['context' => 'array', 'effective_at' => 'datetime']; }
}
