<?php

declare(strict_types=1);

namespace App\Labs\Booking;

final readonly class BookingRequest { public function __construct(public int $resourceId, public string $from, public string $to) {} }
