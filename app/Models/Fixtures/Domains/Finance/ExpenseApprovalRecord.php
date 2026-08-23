<?php

namespace App\Models\Fixtures\Domains\Finance;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Factories\Factory;
use Database\Factories\Domains\Finance\ExpenseApprovalRecordFactory;
use Illuminate\Database\Eloquent\Model;

final class ExpenseApprovalRecord extends Model
{
    use HasFactory;
    protected $table = 'lab_domain_expense_approval';
    protected $guarded = [];
    protected static function newFactory(): Factory { return ExpenseApprovalRecordFactory::new(); }
    protected function casts(): array { return ['context' => 'array', 'effective_at' => 'datetime']; }
}
