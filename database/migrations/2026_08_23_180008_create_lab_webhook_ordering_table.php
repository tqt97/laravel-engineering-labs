<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('lab_webhook_inbox', function (Blueprint $table): void {
            $table->id();
            $table->string('provider')->index();
            $table->string('event_id');
            $table->string('aggregate_key')->index();
            $table->unsignedBigInteger('event_version')->nullable();
            $table->string('status')->index();
            $table->json('payload');
            $table->unique(['provider','event_id']);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lab_webhook_inbox');
    }
};
