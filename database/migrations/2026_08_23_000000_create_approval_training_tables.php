<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('approval_requests', function (Blueprint $table): void {
            $table->id();
            $table->string('status',24)->index();
            $table->unsignedBigInteger('requester_id')->index();
            $table->bigInteger('amount_minor')->nullable();
            $table->jsonb('payload');
            $table->timestampsTz();
        });
        Schema::create('approval_steps', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('approval_request_id')->constrained()->cascadeOnDelete();
            $table->unsignedInteger('step_no');
            $table->string('role',48);
            $table->unsignedBigInteger('approver_id')->nullable()->index();
            $table->string('status',24)->index();
            $table->timestampTz('decided_at')->nullable();
            $table->timestampsTz();
            $table->unique(['approval_request_id','step_no']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('approval_steps');
        Schema::dropIfExists('approval_requests');
    }
};
