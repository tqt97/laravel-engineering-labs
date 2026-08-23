<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('feed_items', function (Blueprint $table): void {
            $table->id();
            $table->string('type',32)->index();
            $table->timestampTz('published_at')->index();
            $table->jsonb('payload');
            $table->timestampsTz();
            $table->index(['published_at','id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('feed_items');
    }
};
