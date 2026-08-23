<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('lab_login_security_events', function (Blueprint $table): void {
            $table->id();
            $table->string('principal_key')->index();
            $table->string('ip_address',45)->index();
            $table->string('outcome')->index();
            $table->timestamp('occurred_at')->index();
            $table->string('correlation_id')->nullable()->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lab_login_security_events');
    }
};
