<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('lab_upload_chunks', function (Blueprint $table): void {
            $table->id();
            $table->uuid('upload_id')->index();
            $table->unsignedInteger('chunk_index');
            $table->string('checksum',64);
            $table->unsignedBigInteger('size_bytes');
            $table->string('status')->index();
            $table->unique(['upload_id','chunk_index']);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lab_upload_chunks');
    }
};
