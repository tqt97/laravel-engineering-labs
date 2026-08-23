<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('content_blobs', function (Blueprint $table): void {
            $table->id();
            $table->char('sha256',64)->unique();
            $table->unsignedBigInteger('size_bytes');
            $table->string('path')->unique();
            $table->unsignedBigInteger('reference_count')->default(0);
            $table->timestampsTz();
        });
        Schema::create('blob_references', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('content_blob_id')->constrained('content_blobs')->cascadeOnDelete();
            $table->string('owner_type',64);
            $table->unsignedBigInteger('owner_id');
            $table->timestampsTz();
            $table->unique(['content_blob_id','owner_type','owner_id'],'blob_ref_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('blob_references');
        Schema::dropIfExists('content_blobs');
    }
};
