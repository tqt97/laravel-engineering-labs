<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('report_exports', function (Blueprint $table): void {
            $table->id();
            $table->string('format', 16);
            $table->string('status', 24)->index();
            $table->jsonb('filters')->nullable();
            $table->string('file_path')->nullable();
            $table->unsignedBigInteger('requested_by')->nullable()->index();
            $table->timestampTz('completed_at')->nullable();
            $table->timestampsTz();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('report_exports');
    }
};
