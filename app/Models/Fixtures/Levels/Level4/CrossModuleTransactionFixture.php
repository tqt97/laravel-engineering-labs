<?php

namespace App\Models\Fixtures\Levels\Level4;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

final class CrossModuleTransactionFixture extends Model
{
    use HasFactory;
    protected $table = 'lab_cross_module_transaction';
    protected $guarded = [];
    protected static function newFactory(): \Database\Factories\Levels\Level4\CrossModuleTransactionFactory { return \Database\Factories\Levels\Level4\CrossModuleTransactionFactory::new(); }
}
