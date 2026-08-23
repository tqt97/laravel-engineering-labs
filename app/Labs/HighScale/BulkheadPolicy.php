<?php

declare(strict_types=1);

namespace App\Labs\HighScale;

final class BulkheadPolicy { public function allows(array $context=[]): bool { return true; } }
