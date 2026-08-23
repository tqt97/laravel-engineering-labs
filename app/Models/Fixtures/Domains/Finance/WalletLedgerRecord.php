<?php

namespace App\Models\Fixtures\Domains\Finance;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

final class WalletLedgerRecord extends Model
{
    use HasFactory;
    protected $table = 'lab_domain_wallet_ledger';
    protected $guarded = [];
    protected function casts(): array { return ['context' => 'array', 'effective_at' => 'datetime']; }
}
