<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('lab_event_schema_versioning', function (Blueprint $table): void {
            $table->id();
            $table->string('provider');
            $table->string('event_id');
            $table->unsignedInteger('event_version')->default(0);
            $table->json('payload')->default('{}');
            $table->timestamps();
            $table->index('provider');
        });
    }
    public function down(): void { Schema::dropIfExists('lab_event_schema_versioning'); }
};
