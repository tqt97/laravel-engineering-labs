<?php

namespace App\Models\Fixtures\Domains\Finance;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

final class ExpenseApprovalRecord extends Model
{
    use HasFactory;
    protected $table = 'lab_domain_expense_approval';
    protected $guarded = [];
    protected function casts(): array { return ['context' => 'array', 'effective_at' => 'datetime']; }
}
