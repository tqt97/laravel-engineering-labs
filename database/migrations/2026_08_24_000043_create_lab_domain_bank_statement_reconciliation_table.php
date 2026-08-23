<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('lab_domain_bank_statement_reconciliation', function (Blueprint $table): void {
            $table->id();
            $table->string('business_key');
            $table->string('state')->default('pending');
            $table->unsignedBigInteger('version')->default(1);
            $table->json('context')->nullable();
            $table->timestamp('effective_at')->nullable();
            $table->timestamps();
            $table->unique('business_key');
            $table->index(['state', 'effective_at']);
        });
    }
    public function down(): void { Schema::dropIfExists('lab_domain_bank_statement_reconciliation'); }
};
