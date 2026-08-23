<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('lab_cache_versions', function (Blueprint $table): void {
            $table->id();
            $table->string('namespace')->index();
            $table->string('entity_key')->index();
            $table->unsignedBigInteger('version')->default(1);
            $table->unique(['namespace','entity_key']);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lab_cache_versions');
    }
};
