<?php
namespace Database\Seeders;
use Database\Seeders\TrainingFixtures\LabApiDeduplicationRecordSeeder;
use Database\Seeders\TrainingFixtures\LabStockItemsRecordSeeder;
use Database\Seeders\TrainingFixtures\LabIdempotencyReceiptsRecordSeeder;
use Illuminate\Database\Seeder;
final class DatabaseSeeder extends Seeder { public function run(): void { $this->call([
            LabApiDeduplicationRecordSeeder::class,
            LabStockItemsRecordSeeder::class,
            LabIdempotencyReceiptsRecordSeeder::class,
        ]); } }
