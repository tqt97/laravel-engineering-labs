<?php
namespace App\Notifications;
use App\Notifications\Contracts\NotificationChannel;
use App\Notifications\Enums\ChannelType;
use Illuminate\Contracts\Container\Container;
use InvalidArgumentException;
final class ChannelRegistry
{
    /** @var array<string, class-string<NotificationChannel>> */
    private array $channels = [];
    public function __construct(private readonly Container $container) {}
    /** @param class-string<NotificationChannel> $implementation */
    public function register(ChannelType $type, string $implementation): void { $this->channels[$type->value] = $implementation; }
    public function get(ChannelType $type): NotificationChannel
    {
        $implementation = $this->channels[$type->value] ?? throw new InvalidArgumentException("Channel [{$type->value}] is not registered.");
        return $this->container->make($implementation);
    }
}
