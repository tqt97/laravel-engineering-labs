<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('lab_job_controls', function (Blueprint $table): void {
            $table->id();
            $table->uuid('job_key')->unique();
            $table->string('status')->index();
            $table->boolean('cancel_requested')->default(false);
            $table->unsignedBigInteger('checkpoint')->default(0);
            $table->timestamp('cancel_requested_at')->nullable();
            $table->timestamp('stopped_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lab_job_controls');
    }
};
