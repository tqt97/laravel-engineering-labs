<?php
namespace Tests\Unit\Labs\SessionDevice; use App\Labs\SessionDevice\SessionRevocationPolicy; use PHPUnit\Framework\TestCase;
final class SessionRevocationPolicyTest extends TestCase { public function test_revoke_all_can_keep_current_session(): void { self::assertFalse((new SessionRevocationPolicy())->shouldRevoke('current','*','current')); } }
