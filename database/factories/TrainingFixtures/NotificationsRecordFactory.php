<?php
namespace Database\Factories\TrainingFixtures;
use App\Models\TrainingFixtures\NotificationsRecord; use Illuminate\Database\Eloquent\Factories\Factory;
/** @extends Factory<NotificationsRecord> */ final class NotificationsRecordFactory extends Factory { protected $model=NotificationsRecord::class; public function definition(): array { return ['event_type'=>'deployment.failed','payload'=>['service'=>'payments'],'status'=>'pending']; } }
