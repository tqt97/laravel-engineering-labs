<?php

declare(strict_types=1);

namespace App\Labs\OrderEvents;

final class IdempotentOrderConsumer { public function __construct(private ProcessedMessageStore $store) {} public function handle(string $messageId, callable $effect): bool { if(!$this->store->first($messageId)) return false; $effect(); return true; } }
