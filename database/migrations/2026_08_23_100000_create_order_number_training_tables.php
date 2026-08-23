<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('number_sequences', function (Blueprint $table): void {
            $table->id();
            $table->string('scope')->unique();
            $table->unsignedBigInteger('next_value')->default(1);
            $table->timestampsTz();
        });
        Schema::create('numbered_orders', function (Blueprint $table): void {
            $table->id();
            $table->string('order_number')->unique();
            $table->string('sequence_scope')->index();
            $table->unsignedBigInteger('sequence_value');
            $table->timestampsTz();
            $table->unique(['sequence_scope','sequence_value']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('numbered_orders');
        Schema::dropIfExists('number_sequences');
    }
};
