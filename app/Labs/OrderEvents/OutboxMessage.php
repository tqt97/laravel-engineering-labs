<?php

declare(strict_types=1);

namespace App\Labs\OrderEvents;

final class OutboxMessage { public function __construct(public string $id, public string $type, public array $payload, public bool $published=false) {} }
