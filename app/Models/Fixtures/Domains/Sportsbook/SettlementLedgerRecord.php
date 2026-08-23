<?php

namespace App\Models\Fixtures\Domains\Sportsbook;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Factories\Factory;
use Database\Factories\Domains\Sportsbook\SettlementLedgerRecordFactory;
use Illuminate\Database\Eloquent\Model;

final class SettlementLedgerRecord extends Model
{
    use HasFactory;
    protected $table = 'lab_domain_settlement_ledger';
    protected $guarded = [];
    protected static function newFactory(): Factory { return SettlementLedgerRecordFactory::new(); }
    protected function casts(): array { return ['context' => 'array', 'effective_at' => 'datetime']; }
}
