<?php

declare(strict_types=1);

namespace App\Labs\Cache;

final class StampedeGuard { private array $locks=[]; public function acquire(string $key): bool { if(isset($this->locks[$key])) return false; return $this->locks[$key]=true; } public function release(string $key): void { unset($this->locks[$key]); } }
