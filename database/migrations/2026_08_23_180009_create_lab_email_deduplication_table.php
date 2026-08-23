<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('lab_email_deliveries', function (Blueprint $table): void {
            $table->id();
            $table->string('delivery_key')->unique();
            $table->string('recipient')->index();
            $table->string('template_key')->index();
            $table->string('status')->index();
            $table->string('provider_message_id')->nullable();
            $table->unsignedInteger('attempts')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lab_email_deliveries');
    }
};
