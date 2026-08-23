<?php

namespace App\Models\Fixtures\Domains\Sportsbook;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Factories\Factory;
use Database\Factories\Domains\Sportsbook\BetSlipValidationRecordFactory;
use Illuminate\Database\Eloquent\Model;

final class BetSlipValidationRecord extends Model
{
    use HasFactory;
    protected $table = 'lab_domain_bet_slip_validation';
    protected $guarded = [];
    protected static function newFactory(): Factory { return BetSlipValidationRecordFactory::new(); }
    protected function casts(): array { return ['context' => 'array', 'effective_at' => 'datetime']; }
}
