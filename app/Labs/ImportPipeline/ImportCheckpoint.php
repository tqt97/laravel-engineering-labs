<?php

declare(strict_types=1);

namespace App\Labs\ImportPipeline;

final class ImportCheckpoint { public function __construct(public readonly array $context=[]) {} public function handle(array $input=[]): array { return $input + $this->context; } }
