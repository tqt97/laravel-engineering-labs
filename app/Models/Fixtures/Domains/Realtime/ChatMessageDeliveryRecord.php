<?php

namespace App\Models\Fixtures\Domains\Realtime;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Factories\Factory;
use Database\Factories\Domains\Realtime\ChatMessageDeliveryRecordFactory;
use Illuminate\Database\Eloquent\Model;

final class ChatMessageDeliveryRecord extends Model
{
    use HasFactory;
    protected $table = 'lab_domain_chat_message_delivery';
    protected $guarded = [];
    protected static function newFactory(): Factory { return ChatMessageDeliveryRecordFactory::new(); }
    protected function casts(): array { return ['context' => 'array', 'effective_at' => 'datetime']; }
}
