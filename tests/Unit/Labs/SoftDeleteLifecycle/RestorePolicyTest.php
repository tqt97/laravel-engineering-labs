<?php
namespace Tests\Unit\Labs\SoftDeleteLifecycle; use App\Labs\SoftDeleteLifecycle\RestorePolicy; use PHPUnit\Framework\TestCase;
final class RestorePolicyTest extends TestCase { public function test_restore_rejects_active_unique_conflict(): void { $this->expectException(\DomainException::class); (new RestorePolicy())->assertCanRestore(true,false); } }
