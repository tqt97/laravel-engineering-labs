<?php
namespace Tests\Unit\Labs\FormDraft; use App\Labs\FormDraft\DraftVersion; use PHPUnit\Framework\TestCase;
final class DraftVersionTest extends TestCase { public function test_stale_autosave_is_rejected(): void { $this->expectException(\DomainException::class); (new DraftVersion())->assertExpected(2,3); } }
