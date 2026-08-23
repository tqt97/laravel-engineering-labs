<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('lab_export_job_plus_signed_link', function (Blueprint $table): void {
            $table->id();
            $table->string('job_key');
            $table->string('status');
            $table->unsignedInteger('attempts')->default(0);
            $table->timestamp('available_at')->nullable();
            $table->timestamps();
            $table->index('job_key');
        });
    }
    public function down(): void { Schema::dropIfExists('lab_export_job_plus_signed_link'); }
};
