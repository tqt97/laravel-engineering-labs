<?php
namespace App\Models\DomainDepth\Finance;
use Database\Factories\DomainDepth\Finance\TransferRecordFactory;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
final class TransferRecord extends Model
{
    use HasFactory;
    protected $table = 'dd_exec_finance_transfers';
    protected $guarded = [];
    protected function casts(): array { return ['snapshot' => 'array']; }
    protected static function newFactory(): Factory { return TransferRecordFactory::new(); }
}
