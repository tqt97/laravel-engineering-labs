<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('lab_lease_plus_fencing_token', function (Blueprint $table): void {
            $table->id();
            $table->string('subject_key');
            $table->string('token_hash');
            $table->timestamp('expires_at')->nullable();
            $table->timestamp('consumed_at')->nullable();
            $table->timestamps();
            $table->index('subject_key');
        });
    }
    public function down(): void { Schema::dropIfExists('lab_lease_plus_fencing_token'); }
};
