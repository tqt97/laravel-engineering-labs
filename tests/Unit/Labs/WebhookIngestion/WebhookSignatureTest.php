<?php
namespace Tests\Unit\Labs\WebhookIngestion; use App\Labs\WebhookIngestion\WebhookSignature; use PHPUnit\Framework\TestCase;
final class WebhookSignatureTest extends TestCase { public function test_tampered_payload_is_rejected(): void { $s=new WebhookSignature(); $sig=$s->sign('{"id":1}','secret'); self::assertFalse($s->verify('{"id":2}',$sig,'secret')); } }
