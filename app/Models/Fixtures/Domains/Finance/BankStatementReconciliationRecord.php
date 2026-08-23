<?php

namespace App\Models\Fixtures\Domains\Finance;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Factories\Factory;
use Database\Factories\Domains\Finance\BankStatementReconciliationRecordFactory;
use Illuminate\Database\Eloquent\Model;

final class BankStatementReconciliationRecord extends Model
{
    use HasFactory;
    protected $table = 'lab_domain_bank_statement_reconciliation';
    protected $guarded = [];
    protected static function newFactory(): Factory { return BankStatementReconciliationRecordFactory::new(); }
    protected function casts(): array { return ['context' => 'array', 'effective_at' => 'datetime']; }
}
