<?php
namespace Tests\Feature\DomainDepth\Executable;
use App\Labs\DomainDepth\Executable\RealtimeExecutableLab;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
final class RealtimeExecutableLabTest extends TestCase
{
    use RefreshDatabase;
    public function test_happy_path_keeps_single_aggregate_and_builds_projection(): void
    {
        $result = app(RealtimeExecutableLab::class)->run(['failure' => 'none']);
        $this->assertSame('safe', $result['outcome']);
        $this->assertSame(1, $result['metrics']['aggregate_count']);
        $this->assertSame(1, $result['metrics']['projection_version']);
    }
    public function test_duplicate_delivery_is_idempotent(): void
    {
        $result = app(RealtimeExecutableLab::class)->run(['failure' => 'duplicate_event']);
        $this->assertSame(1, $result['metrics']['aggregate_count']);
        $this->assertSame(1, $result['metrics']['projection_version']);
    }
}
