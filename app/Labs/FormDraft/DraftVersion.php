<?php
namespace App\Labs\FormDraft;
final class DraftVersion { public function assertExpected(int $expected,int $actual): void { if ($expected!==$actual) throw new \DomainException('Draft version conflict.'); } public function next(int $actual): int { return $actual+1; } }
