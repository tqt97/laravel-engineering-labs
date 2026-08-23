<?php
namespace App\Labs\OutboundWebhook;
final class WebhookDeliveryPolicy { public function signature(string $payload,string $secret): string { return hash_hmac('sha256',$payload,$secret); } public function nextDelaySeconds(int $attempt): ?int { return [1=>10,2=>60,3=>300,4=>1800][$attempt] ?? null; } public function retryable(int $status): bool { return $status===429 || $status>=500; } }
