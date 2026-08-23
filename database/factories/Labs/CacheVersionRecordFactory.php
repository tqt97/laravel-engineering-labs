<?php

namespace Database\Factories\Labs;

use App\Models\Labs\CacheVersionRecord;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<CacheVersionRecord> */
final class CacheVersionRecordFactory extends Factory
{
    protected $model = CacheVersionRecord::class;

    public function definition(): array
    {
        return [
            'namespace' => 'catalog',
            'entity_key' => fake()->unique()->uuid(),
            'version' => 1,
        ];
    }
}
