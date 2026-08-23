<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('user_imports', function (Blueprint $table): void {
            $table->id();
            $table->string('status',24)->index();
            $table->string('source_path');
            $table->unsignedBigInteger('total_rows')->default(0);
            $table->unsignedBigInteger('processed_rows')->default(0);
            $table->unsignedBigInteger('failed_rows')->default(0);
            $table->timestampsTz();
        });
        Schema::create('user_import_rows', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('user_import_id')->constrained('user_imports')->cascadeOnDelete();
            $table->unsignedBigInteger('row_number');
            $table->string('status',24)->index();
            $table->jsonb('payload');
            $table->jsonb('errors')->nullable();
            $table->timestampsTz();
            $table->unique(['user_import_id','row_number']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('user_import_rows');
        Schema::dropIfExists('user_imports');
    }
};
