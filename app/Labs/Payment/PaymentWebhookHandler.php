<?php

declare(strict_types=1);

namespace App\Labs\Payment;

final class PaymentWebhookHandler { private array $processed=[]; public function handle(string $eventId, callable $apply): bool { if(isset($this->processed[$eventId])) return false; $apply(); $this->processed[$eventId]=true; return true; } }
