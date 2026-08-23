<?php
namespace App\Providers;
use App\Notifications\ChannelRegistry;
use App\Notifications\Channels\ChatworkChannel;
use App\Notifications\Channels\SlackChannel;
use App\Notifications\Enums\ChannelType;
use Illuminate\Support\ServiceProvider;
final class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(ChannelRegistry::class, function ($app): ChannelRegistry {
            $registry = new ChannelRegistry($app);
            $registry->register(ChannelType::SLACK, SlackChannel::class);
            $registry->register(ChannelType::CHATWORK, ChatworkChannel::class);
            return $registry;
        });
    }
    public function boot(): void {}
}
