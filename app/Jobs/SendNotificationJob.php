<?php
namespace App\Jobs;
use App\Notifications\Data\NotificationMessage;
use App\Notifications\Enums\ChannelType;
use App\Notifications\NotificationChannelFactory;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
final class SendNotificationJob implements ShouldQueue
{
    use Queueable;
    public int $tries = 3;
    public int $timeout = 15;
    public function __construct(public readonly ChannelType $channel, public readonly NotificationMessage $message) {}
    public function backoff(): array { return [5, 30, 120]; }
    public function handle(NotificationChannelFactory $factory): void { $factory->make($this->channel)->send($this->message); }
}
