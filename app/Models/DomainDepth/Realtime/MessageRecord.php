<?php
namespace App\Models\DomainDepth\Realtime;
use Database\Factories\DomainDepth\Realtime\MessageRecordFactory;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
final class MessageRecord extends Model
{
    use HasFactory;
    protected $table = 'dd_exec_realtime_messages';
    protected $guarded = [];
    protected function casts(): array { return ['snapshot' => 'array']; }
    protected static function newFactory(): Factory { return MessageRecordFactory::new(); }
}
