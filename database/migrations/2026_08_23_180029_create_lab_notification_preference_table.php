<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('lab_notification_preferences', function (Blueprint $table): void {
            $table->id();
            $table->string('scope_type')->index();
            $table->string('scope_key')->index();
            $table->string('event_key')->index();
            $table->string('channel')->index();
            $table->string('decision');
            $table->unique(['scope_type','scope_key','event_key','channel']);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lab_notification_preferences');
    }
};
