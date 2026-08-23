<?php

declare(strict_types=1);

namespace App\Labs\OrderEvents;

final class OutboxPublisher { public function publish(OutboxMessage $message, callable $send): void { if($message->published) return; $send($message); $message->published=true; } }
