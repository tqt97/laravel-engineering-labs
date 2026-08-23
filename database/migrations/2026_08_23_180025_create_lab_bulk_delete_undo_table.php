<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('lab_delete_batches', function (Blueprint $table): void {
            $table->id();
            $table->uuid('batch_key')->unique();
            $table->unsignedBigInteger('actor_id')->nullable()->index();
            $table->string('status')->index();
            $table->string('undo_token_hash',64)->unique();
            $table->unsignedInteger('item_count');
            $table->timestamp('undo_expires_at')->index();
            $table->timestamp('restored_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lab_delete_batches');
    }
};
