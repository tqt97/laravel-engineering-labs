<?php

declare(strict_types=1);

namespace App\Labs\Inventory;

enum ReservationStatus: string { case RESERVED='reserved'; case COMMITTED='committed'; case RELEASED='released'; case EXPIRED='expired'; }
