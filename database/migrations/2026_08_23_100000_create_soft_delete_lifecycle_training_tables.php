<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('soft_delete_documents', function (Blueprint $table): void {
            $table->id();
            $table->string('slug');
            $table->string('title');
            $table->softDeletesTz();
            $table->timestampsTz();
        });
        DB::statement("CREATE UNIQUE INDEX soft_delete_documents_active_slug_unique ON soft_delete_documents (slug) WHERE deleted_at IS NULL");
    }

    public function down(): void
    {
        Schema::dropIfExists('soft_delete_documents');
    }
};
