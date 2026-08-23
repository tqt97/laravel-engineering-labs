<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('lab_download_audits', function (Blueprint $table): void {
            $table->id();
            $table->string('file_key')->index();
            $table->unsignedBigInteger('user_id')->index();
            $table->string('decision')->index();
            $table->timestamp('expires_at')->nullable();
            $table->timestamp('accessed_at')->nullable();
            $table->string('correlation_id')->nullable()->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lab_download_audits');
    }
};
