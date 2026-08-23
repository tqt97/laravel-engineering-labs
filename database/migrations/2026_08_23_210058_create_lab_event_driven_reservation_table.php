<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('lab_event_driven_reservation', function (Blueprint $table): void {
            $table->id();
            $table->string('resource_key');
            $table->integer('quantity')->default(0);
            $table->string('status');
            $table->timestamp('expires_at')->nullable();
            $table->timestamps();
            $table->index('resource_key');
        });
    }
    public function down(): void { Schema::dropIfExists('lab_event_driven_reservation'); }
};
