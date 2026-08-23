<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('lab_editable_records', function (Blueprint $table): void {
            $table->id();
            $table->string('record_key')->unique();
            $table->text('content')->nullable();
            $table->unsignedBigInteger('version')->default(1);
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lab_editable_records');
    }
};
