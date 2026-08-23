<?php

namespace App\Models\Fixtures\Domains\Media;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Factories\Factory;
use Database\Factories\Domains\Media\MediaEntitlementRecordFactory;
use Illuminate\Database\Eloquent\Model;

final class MediaEntitlementRecord extends Model
{
    use HasFactory;
    protected $table = 'lab_domain_media_entitlement';
    protected $guarded = [];
    protected static function newFactory(): Factory { return MediaEntitlementRecordFactory::new(); }
    protected function casts(): array { return ['context' => 'array', 'effective_at' => 'datetime']; }
}
