<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('lab_inventory_transfers', function (Blueprint $table): void {
            $table->id();
            $table->uuid('transfer_key')->unique();
            $table->string('sku')->index();
            $table->string('source_warehouse')->index();
            $table->string('destination_warehouse')->index();
            $table->unsignedInteger('quantity');
            $table->string('status')->index();
            $table->unsignedBigInteger('version')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lab_inventory_transfers');
    }
};
