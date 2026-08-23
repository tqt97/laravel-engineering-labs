<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('lab_notification_preference', function (Blueprint $table): void {
            $table->id();
            $table->string('business_key')->unique();
            $table->string('status')->index();
            $table->unsignedBigInteger('version')->default(0);
            $table->json('payload')->nullable();
            $table->timestamp('expires_at')->nullable()->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lab_notification_preference');
    }
};
