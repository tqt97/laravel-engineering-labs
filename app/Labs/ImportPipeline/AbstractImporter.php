<?php

declare(strict_types=1);

namespace App\Labs\ImportPipeline;

abstract class AbstractImporter { final public function run(array $rows): array { return $this->transform($rows); } abstract protected function transform(array $rows): array; }
