<?php
namespace Tests\Unit\Labs\ApiVersioning; use App\Labs\ApiVersioning\UserResponseTransformer; use PHPUnit\Framework\TestCase;
final class UserResponseTransformerTest extends TestCase { public function test_v1_contract_is_not_changed_by_v2(): void { $t=new UserResponseTransformer(); self::assertSame(['id'=>1,'name'=>'Tuan'],$t->transform(['id'=>1,'name'=>'Tuan'],'v1')); } }
