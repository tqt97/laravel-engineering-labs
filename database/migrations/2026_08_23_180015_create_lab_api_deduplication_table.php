<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('lab_idempotency_records', function (Blueprint $table): void {
            $table->id();
            $table->string('scope')->index();
            $table->string('idempotency_key');
            $table->string('request_hash',64);
            $table->string('status')->index();
            $table->unsignedSmallInteger('response_code')->nullable();
            $table->json('response_body')->nullable();
            $table->unique(['scope','idempotency_key']);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lab_idempotency_records');
    }
};
