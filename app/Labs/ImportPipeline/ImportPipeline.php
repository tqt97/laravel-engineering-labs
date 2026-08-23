<?php
declare(strict_types=1);
namespace App\Labs\ImportPipeline;
final class ImportPipeline { public function __construct(private array $steps) {} public function process(array $row): array { foreach($this->steps as $step){$row=$step->process($row);} return $row; } }
