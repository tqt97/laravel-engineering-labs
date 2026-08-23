<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table): void {
            $table->id();
            $table->string('sku')->unique();
            $table->string('name');
            $table->string('status', 24)->index();
            $table->unsignedBigInteger('category_id')->nullable()->index();
            $table->bigInteger('price_minor')->index();
            $table->text('search_text')->nullable();
            $table->timestampsTz();
            $table->index(['status','category_id','price_minor']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
