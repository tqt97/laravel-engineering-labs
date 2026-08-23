<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('lab_unread_counters', function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('user_id')->index();
            $table->string('stream_key')->index();
            $table->unsignedBigInteger('unread_count')->default(0);
            $table->unsignedBigInteger('source_version')->default(0);
            $table->timestamp('reconciled_at')->nullable();
            $table->unique(['user_id','stream_key']);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lab_unread_counters');
    }
};
