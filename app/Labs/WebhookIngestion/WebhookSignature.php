<?php
namespace App\Labs\WebhookIngestion;
final class WebhookSignature { public function sign(string $payload,string $secret): string { return hash_hmac('sha256',$payload,$secret); } public function verify(string $payload,string $signature,string $secret): bool { return hash_equals($this->sign($payload,$secret),$signature); } }
