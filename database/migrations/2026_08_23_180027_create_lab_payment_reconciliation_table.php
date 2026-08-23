<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('lab_reconciliation_items', function (Blueprint $table): void {
            $table->id();
            $table->string('provider')->index();
            $table->string('provider_reference');
            $table->string('local_reference')->nullable()->index();
            $table->bigInteger('amount_minor');
            $table->char('currency',3);
            $table->string('status')->index();
            $table->json('evidence')->nullable();
            $table->unique(['provider','provider_reference']);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lab_reconciliation_items');
    }
};
