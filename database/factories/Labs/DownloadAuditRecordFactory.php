<?php

namespace Database\Factories\Labs;

use App\Models\Labs\DownloadAuditRecord;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<DownloadAuditRecord> */
final class DownloadAuditRecordFactory extends Factory
{
    protected $model = DownloadAuditRecord::class;

    public function definition(): array
    {
        return [
            'file_key' => 'private/report.pdf',
            'user_id' => 1,
            'decision' => 'pending',
            'expires_at' => now()->addHour(),
            'accessed_at' => null,
            'correlation_id' => fake()->word(),
        ];
    }
}
