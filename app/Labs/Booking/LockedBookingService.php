<?php

declare(strict_types=1);

namespace App\Labs\Booking;

final class LockedBookingService { public function reserve(int &$available): bool { if($available < 1) return false; $available--; return true; } }
