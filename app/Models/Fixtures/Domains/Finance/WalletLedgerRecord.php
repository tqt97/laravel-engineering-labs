<?php

namespace App\Models\Fixtures\Domains\Finance;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Factories\Factory;
use Database\Factories\Domains\Finance\WalletLedgerRecordFactory;
use Illuminate\Database\Eloquent\Model;

final class WalletLedgerRecord extends Model
{
    use HasFactory;
    protected $table = 'lab_domain_wallet_ledger';
    protected $guarded = [];
    protected static function newFactory(): Factory { return WalletLedgerRecordFactory::new(); }
    protected function casts(): array { return ['context' => 'array', 'effective_at' => 'datetime']; }
}
