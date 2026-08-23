<?php

namespace App\Models\Fixtures\Domains\Logistics;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Factories\Factory;
use Database\Factories\Domains\Logistics\ProofOfDeliveryRecordFactory;
use Illuminate\Database\Eloquent\Model;

final class ProofOfDeliveryRecord extends Model
{
    use HasFactory;
    protected $table = 'lab_domain_proof_of_delivery';
    protected $guarded = [];
    protected static function newFactory(): Factory { return ProofOfDeliveryRecordFactory::new(); }
    protected function casts(): array { return ['context' => 'array', 'effective_at' => 'datetime']; }
}
