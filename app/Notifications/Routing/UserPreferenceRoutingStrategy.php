<?php
namespace App\Notifications\Routing;
use App\Notifications\Contracts\NotificationRoutingStrategy;
use App\Notifications\Data\NotificationContext;
final class UserPreferenceRoutingStrategy implements NotificationRoutingStrategy
{
    public function channelsFor(NotificationContext $context): array { return array_values(array_unique($context->preferredChannels, SORT_REGULAR)); }
}
