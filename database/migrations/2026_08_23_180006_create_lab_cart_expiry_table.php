<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('lab_carts', function (Blueprint $table): void {
            $table->id();
            $table->uuid('cart_key')->unique();
            $table->unsignedBigInteger('user_id')->nullable()->index();
            $table->string('status')->index();
            $table->unsignedBigInteger('pricing_version')->default(0);
            $table->timestamp('expires_at')->index();
            $table->timestamp('revalidated_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lab_carts');
    }
};
