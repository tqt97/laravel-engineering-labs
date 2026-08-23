<?php
declare(strict_types=1);
namespace App\Labs\ModularMonolith;
final class ArchitectureBoundaryRule { public function isForbiddenDependency(string $fromModule,string $targetNamespace): bool { return str_contains($targetNamespace,'\\Domain\\') && !str_contains($targetNamespace,"\\{$fromModule}\\"); } }
