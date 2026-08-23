<?php

namespace App\Models\Fixtures\Domains\Marketplace;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Factories\Factory;
use Database\Factories\Domains\Marketplace\EscrowReleaseRecordFactory;
use Illuminate\Database\Eloquent\Model;

final class EscrowReleaseRecord extends Model
{
    use HasFactory;
    protected $table = 'lab_domain_escrow_release';
    protected $guarded = [];
    protected static function newFactory(): Factory { return EscrowReleaseRecordFactory::new(); }
    protected function casts(): array { return ['context' => 'array', 'effective_at' => 'datetime']; }
}
