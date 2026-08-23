<?php
namespace Tests\Unit;
use App\Notifications\Data\NotificationContext;
use App\Notifications\Enums\ChannelType;
use App\Notifications\Routing\UserPreferenceRoutingStrategy;
use PHPUnit\Framework\TestCase;
final class UserPreferenceRoutingStrategyTest extends TestCase
{
    public function test_it_routes_using_user_preferences_without_involving_the_factory(): void
    {
        $channels = (new UserPreferenceRoutingStrategy())->channelsFor(new NotificationContext('deployment_failed', [ChannelType::SLACK, ChannelType::CHATWORK]));
        self::assertSame([ChannelType::SLACK, ChannelType::CHATWORK], $channels);
    }
}
