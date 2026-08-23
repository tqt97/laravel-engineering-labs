<?php

declare(strict_types=1);

namespace App\Labs\Booking;

final class OptimisticBookingService { public function reserve(int $expectedVersion, int $actualVersion): int { if($expectedVersion !== $actualVersion) throw new BookingConflict('Version conflict'); return $actualVersion + 1; } }
