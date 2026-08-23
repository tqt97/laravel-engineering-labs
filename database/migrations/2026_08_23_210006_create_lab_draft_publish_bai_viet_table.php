<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('lab_draft_publish_bai_viet', function (Blueprint $table): void {
            $table->id();
            $table->string('content_key');
            $table->string('status');
            $table->unsignedInteger('version')->default(0);
            $table->json('metadata')->default('{}');
            $table->timestamps();
            $table->index('content_key');
        });
    }
    public function down(): void { Schema::dropIfExists('lab_draft_publish_bai_viet'); }
};
