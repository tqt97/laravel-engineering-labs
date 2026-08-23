<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        DB::statement('CREATE EXTENSION IF NOT EXISTS btree_gist');
        Schema::create('booking_rooms', function (Blueprint $table): void {
            $table->id();
            $table->string('code')->unique();
            $table->timestampsTz();
        });
        Schema::create('bookings', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('booking_room_id')->constrained('booking_rooms')->cascadeOnDelete();
            $table->unsignedBigInteger('user_id')->index();
            $table->timestampTz('starts_at');
            $table->timestampTz('ends_at');
            $table->string('status',24)->index();
            $table->unsignedBigInteger('version')->default(0);
            $table->timestampsTz();
            $table->index(['booking_room_id','starts_at','ends_at']);
        });
        DB::statement("ALTER TABLE bookings ADD CONSTRAINT bookings_no_overlap EXCLUDE USING gist (booking_room_id WITH =, tstzrange(starts_at, ends_at, '[)') WITH &&) WHERE (status IN ('pending','confirmed'))");
    }
    public function down(): void
    {
        Schema::dropIfExists('bookings');
        Schema::dropIfExists('booking_rooms');
    }
};
