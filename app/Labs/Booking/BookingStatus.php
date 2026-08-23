<?php

declare(strict_types=1);

namespace App\Labs\Booking;

enum BookingStatus: string { case PENDING='pending'; case CONFIRMED='confirmed'; case CHECKED_IN='checked_in'; case COMPLETED='completed'; case CANCELLED='cancelled'; }
