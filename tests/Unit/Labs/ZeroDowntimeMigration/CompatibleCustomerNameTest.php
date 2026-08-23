<?php
namespace Tests\Unit\Labs\ZeroDowntimeMigration; use App\Labs\ZeroDowntimeMigration\CompatibleCustomerName; use PHPUnit\Framework\TestCase;
final class CompatibleCustomerNameTest extends TestCase { public function test_old_row_remains_readable_during_expand_contract(): void { self::assertSame('Tuan Quoc',(new CompatibleCustomerName())->read(['full_name'=>'Tuan Quoc'])); } }
