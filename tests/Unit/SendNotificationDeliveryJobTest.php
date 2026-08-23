<?php
namespace Tests\Unit;
use App\Jobs\SendNotificationDeliveryJob;
use PHPUnit\Framework\TestCase;
final class SendNotificationDeliveryJobTest extends TestCase
{
    public function test_job_represents_exactly_one_delivery_failure_boundary(): void
    {
        $job = new SendNotificationDeliveryJob(123);
        self::assertSame(123, $job->deliveryId);
        self::assertSame(3, $job->tries);
        self::assertSame([5, 30, 120], $job->backoff());
    }
}
