<?php
namespace Tests\Unit\Labs\OutboundWebhook; use App\Labs\OutboundWebhook\WebhookDeliveryPolicy; use PHPUnit\Framework\TestCase;
final class WebhookDeliveryPolicyTest extends TestCase { public function test_4xx_business_error_is_not_retried_except_429(): void { $p=new WebhookDeliveryPolicy(); self::assertFalse($p->retryable(422)); self::assertTrue($p->retryable(429)); } }
