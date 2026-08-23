<?php

declare(strict_types=1);

namespace App\Labs\ImportPipeline;

interface Parser { public function handle(array $context): array; }
