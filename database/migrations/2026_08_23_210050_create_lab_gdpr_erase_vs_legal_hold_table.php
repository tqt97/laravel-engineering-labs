<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('lab_gdpr_erase_vs_legal_hold', function (Blueprint $table): void {
            $table->id();
            $table->string('business_key');
            $table->string('status');
            $table->unsignedInteger('version')->default(0);
            $table->json('payload')->default('{}');
            $table->timestamps();
            $table->index('business_key');
        });
    }
    public function down(): void { Schema::dropIfExists('lab_gdpr_erase_vs_legal_hold'); }
};
