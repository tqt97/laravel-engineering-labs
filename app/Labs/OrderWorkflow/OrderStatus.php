<?php

declare(strict_types=1);

namespace App\Labs\OrderWorkflow;

enum OrderStatus: string { case PENDING='pending'; case ACTIVE='active'; case COMPLETED='completed'; case FAILED='failed'; }
