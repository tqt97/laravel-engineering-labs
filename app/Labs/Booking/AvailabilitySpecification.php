<?php

declare(strict_types=1);

namespace App\Labs\Booking;

final class AvailabilitySpecification { public function isSatisfiedBy(int $available, int $requested=1): bool { return $requested > 0 && $available >= $requested; } }
