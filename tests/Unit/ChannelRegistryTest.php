<?php
namespace Tests\Unit;
use App\Notifications\ChannelRegistry;
use App\Notifications\Channels\SlackChannel;
use App\Notifications\Enums\ChannelType;
use Tests\TestCase;
final class ChannelRegistryTest extends TestCase
{
    public function test_registered_provider_can_be_resolved_through_the_container(): void
    {
        $registry = app(ChannelRegistry::class);
        $this->assertInstanceOf(SlackChannel::class, $registry->get(ChannelType::SLACK));
    }
}
