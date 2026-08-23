<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('lab_loyalty_points', function (Blueprint $table): void {
            $table->id();
            $table->string('account_key');
            $table->bigInteger('delta_minor')->default(0);
            $table->bigInteger('balance_minor')->default(0);
            $table->string('entry_type');
            $table->timestamps();
            $table->index('account_key');
        });
    }
    public function down(): void { Schema::dropIfExists('lab_loyalty_points'); }
};
