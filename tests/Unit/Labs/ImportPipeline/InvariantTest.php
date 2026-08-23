<?php
declare(strict_types=1);
namespace Tests\Unit\Labs\ImportPipeline;
use App\Labs\ImportPipeline\ImportCheckpoint;
use PHPUnit\Framework\TestCase;
final class InvariantTest extends TestCase { public function test_checkpoint_never_moves_backwards(): void { $c=new ImportCheckpoint('I'); $c->commit(10); $this->expectException(\DomainException::class); $c->commit(9); } }
