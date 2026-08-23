<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('lab_multi_tenant_noisy_neighbor', function (Blueprint $table): void {
            $table->id();
            $table->string('tenant_key');
            $table->string('routing_key');
            $table->string('status');
            $table->unsignedInteger('version')->default(0);
            $table->timestamps();
            $table->index('tenant_key');
        });
    }
    public function down(): void { Schema::dropIfExists('lab_multi_tenant_noisy_neighbor'); }
};
