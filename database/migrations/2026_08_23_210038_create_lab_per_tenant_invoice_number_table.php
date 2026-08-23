<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('lab_per_tenant_invoice_number', function (Blueprint $table): void {
            $table->id();
            $table->string('tenant_key');
            $table->string('routing_key');
            $table->string('status');
            $table->unsignedInteger('version')->default(0);
            $table->timestamps();
            $table->index('tenant_key');
        });
    }
    public function down(): void { Schema::dropIfExists('lab_per_tenant_invoice_number'); }
};
