<?php
namespace Tests\Unit\Labs\UniqueSlug; use App\Labs\UniqueSlug\SlugCandidates; use PHPUnit\Framework\TestCase;
final class SlugCandidatesTest extends TestCase { public function test_retry_candidates_are_deterministic(): void { self::assertSame(['hello','hello-2','hello-3'],(new SlugCandidates())->candidates('hello',3)); } }
