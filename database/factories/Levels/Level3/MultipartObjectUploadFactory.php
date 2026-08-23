<?php

namespace Database\Factories\Levels\Level3;

use App\Models\Fixtures\Levels\Level3\MultipartObjectUploadFixture;
use Illuminate\Database\Eloquent\Factories\Factory;

final class MultipartObjectUploadFactory extends Factory
{
    protected $model = MultipartObjectUploadFixture::class;
    public function definition(): array
    {
        return [
            'file_key' => 'demo-' . fake()->unique()->numerify('####'),
            'status' => 'demo-' . fake()->unique()->numerify('####'),
            'checksum' => 'demo-' . fake()->unique()->numerify('####'),
            'storage_path' => 'demo-' . fake()->unique()->numerify('####'),
        ];
    }
}
