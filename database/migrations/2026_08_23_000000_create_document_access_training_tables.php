<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('documents', function (Blueprint $table): void {
            $table->id();
            $table->string('title');
            $table->unsignedBigInteger('owner_id')->index();
            $table->string('classification', 24)->default('internal')->index();
            $table->timestampsTz();
        });
        Schema::create('document_access_grants', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('document_id')->constrained()->cascadeOnDelete();
            $table->unsignedBigInteger('principal_id')->index();
            $table->string('principal_type', 24);
            $table->string('permission', 32);
            $table->timestampTz('expires_at')->nullable();
            $table->timestampsTz();
            $table->unique(['document_id','principal_type','principal_id','permission'],'doc_access_grant_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('document_access_grants');
        Schema::dropIfExists('documents');
    }
};
