<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('lab_multipart_object_upload', function (Blueprint $table): void {
            $table->id();
            $table->string('file_key');
            $table->string('status');
            $table->string('checksum')->nullable();
            $table->string('storage_path')->nullable();
            $table->timestamps();
            $table->index('file_key');
        });
    }
    public function down(): void { Schema::dropIfExists('lab_multipart_object_upload'); }
};
