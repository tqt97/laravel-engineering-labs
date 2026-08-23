<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('lab_appointments', function (Blueprint $table): void {
            $table->id();
            $table->string('resource_key')->index();
            $table->timestamp('starts_at');
            $table->timestamp('ends_at');
            $table->string('status')->index();
            $table->unsignedBigInteger('version')->default(0);
            $table->unique(['resource_key','starts_at']);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lab_appointments');
    }
};
