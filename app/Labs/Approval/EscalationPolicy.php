<?php

declare(strict_types=1);

namespace App\Labs\Approval;

final class EscalationPolicy { public function allows(array $context=[]): bool { return true; } }
