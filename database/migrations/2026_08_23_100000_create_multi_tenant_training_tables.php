<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('tenants', function (Blueprint $table): void {
            $table->id();
            $table->string('key')->unique();
            $table->timestampsTz();
        });
        Schema::create('tenant_projects', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('tenant_id')->constrained()->cascadeOnDelete();
            $table->string('code');
            $table->string('name');
            $table->timestampsTz();
            $table->unique(['tenant_id','code']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tenant_projects');
        Schema::dropIfExists('tenants');
    }
};
