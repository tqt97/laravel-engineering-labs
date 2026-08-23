<?php
namespace App\Models;
use App\Notifications\Enums\NotificationStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
final class Notification extends Model
{
    protected $guarded = [];
    protected function casts(): array { return ['status' => NotificationStatus::class, 'payload' => 'array']; }
    public function deliveries(): HasMany { return $this->hasMany(NotificationDelivery::class); }
}
