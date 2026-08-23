<?php
namespace App\Models;
use App\Notifications\Enums\ChannelType;
use App\Notifications\Enums\DeliveryStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
final class NotificationDelivery extends Model
{
    protected $guarded = [];
    protected function casts(): array { return ['channel' => ChannelType::class, 'status' => DeliveryStatus::class, 'sent_at' => 'immutable_datetime']; }
    public function notification(): BelongsTo { return $this->belongsTo(Notification::class); }
}
