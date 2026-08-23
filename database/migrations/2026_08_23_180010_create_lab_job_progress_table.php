<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('lab_long_jobs', function (Blueprint $table): void {
            $table->id();
            $table->uuid('job_key')->unique();
            $table->string('type')->index();
            $table->string('status')->index();
            $table->unsignedBigInteger('total_units');
            $table->unsignedBigInteger('processed_units')->default(0);
            $table->unsignedBigInteger('checkpoint')->default(0);
            $table->timestamp('finished_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lab_long_jobs');
    }
};
