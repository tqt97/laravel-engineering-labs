<?php
namespace Database\Factories\TrainingFixtures;
use App\Models\TrainingFixtures\NotificationDeliveriesRecord; use App\Models\TrainingFixtures\NotificationsRecord; use Illuminate\Database\Eloquent\Factories\Factory;
/** @extends Factory<NotificationDeliveriesRecord> */ final class NotificationDeliveriesRecordFactory extends Factory { protected $model=NotificationDeliveriesRecord::class; public function definition(): array { return ['notification_id'=>NotificationsRecord::factory(),'channel'=>'slack',
            'idempotency_key' => fake()->unique()->uuid(),
            'status'=>'pending','attempts'=>0,'external_id'=>null,'last_error'=>null,'sent_at'=>null]; } }
