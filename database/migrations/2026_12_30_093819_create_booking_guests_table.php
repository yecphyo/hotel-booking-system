<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('booking_guests', function (Blueprint $table) {
            $table->id();

            $table->foreignId('booking_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->string('first_name');
            $table->string('last_name')->nullable();

            $table->string('email')->nullable();
            $table->string('phone', 30)->nullable();

            $table->boolean('is_primary')->default(false);

            $table->text('special_requests')->nullable();

            $table->timestamps();

            $table->index(['booking_id', 'is_primary']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('booking_guests');
    }
};
