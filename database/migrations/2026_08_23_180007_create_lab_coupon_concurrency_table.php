<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('lab_coupon_redemptions', function (Blueprint $table): void {
            $table->id();
            $table->string('coupon_code')->index();
            $table->string('order_key')->index();
            $table->unsignedBigInteger('user_id')->nullable()->index();
            $table->string('status')->index();
            $table->unique(['coupon_code','order_key']);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lab_coupon_redemptions');
    }
};
