<?php

declare(strict_types=1);

namespace App\Labs\Approval;

interface Approver { public function handle(array $context): array; }
