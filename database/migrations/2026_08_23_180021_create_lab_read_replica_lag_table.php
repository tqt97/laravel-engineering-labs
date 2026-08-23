<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('lab_consistency_tokens', function (Blueprint $table): void {
            $table->id();
            $table->string('session_key')->unique();
            $table->unsignedBigInteger('user_id')->nullable()->index();
            $table->string('resource_key')->index();
            $table->unsignedBigInteger('write_version');
            $table->timestamp('sticky_until')->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lab_consistency_tokens');
    }
};
