<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('lab_import_rows', function (Blueprint $table): void {
            $table->id();
            $table->uuid('batch_id')->index();
            $table->unsignedInteger('row_number');
            $table->string('validation_status')->index();
            $table->json('normalized_payload')->nullable();
            $table->json('errors')->nullable();
            $table->unique(['batch_id','row_number']);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lab_import_rows');
    }
};
