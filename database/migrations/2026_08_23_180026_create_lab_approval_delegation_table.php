<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('lab_approval_delegations', function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('principal_id')->index();
            $table->unsignedBigInteger('delegate_id')->index();
            $table->timestamp('starts_at')->index();
            $table->timestamp('ends_at')->index();
            $table->string('scope')->index();
            $table->boolean('active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lab_approval_delegations');
    }
};
