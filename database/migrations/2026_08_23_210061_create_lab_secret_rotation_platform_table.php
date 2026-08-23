<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('lab_secret_rotation_platform', function (Blueprint $table): void {
            $table->id();
            $table->string('key_id');
            $table->unsignedInteger('version')->default(0);
            $table->string('status');
            $table->timestamp('valid_until')->nullable();
            $table->timestamps();
            $table->index('key_id');
        });
    }
    public function down(): void { Schema::dropIfExists('lab_secret_rotation_platform'); }
};
