<?php

declare(strict_types=1);

namespace App\Labs\DistributedOrder;

enum SagaState: string { case STARTED='started'; case RUNNING='running'; case COMPENSATING='compensating'; case COMPLETED='completed'; case COMPENSATED='compensated'; case FAILED='failed'; }
