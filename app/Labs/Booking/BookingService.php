<?php

declare(strict_types=1);

namespace App\Labs\Booking;

final class BookingService { public function canBook(int $available): bool { return $available > 0; } }
