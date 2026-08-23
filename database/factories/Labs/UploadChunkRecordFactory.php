<?php

namespace Database\Factories\Labs;

use App\Models\Labs\UploadChunkRecord;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<UploadChunkRecord> */
final class UploadChunkRecordFactory extends Factory
{
    protected $model = UploadChunkRecord::class;

    public function definition(): array
    {
        return [
            'upload_id' => fake()->uuid(),
            'chunk_index' => 1,
            'checksum' => hash('sha256', fake()->uuid()),
            'size_bytes' => 1024,
            'status' => 'pending',
        ];
    }
}
