<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();

            $table->string('booking_number')->unique();

            $table->foreignId('user_id')
                ->constrained()
                ->restrictOnDelete();

            $table->foreignId('hotel_id')
                ->constrained()
                ->restrictOnDelete();

            $table->date('check_in');
            $table->date('check_out');

            $table->unsignedTinyInteger('total_adults')->default(1);
            $table->unsignedTinyInteger('total_children')->default(0);
            $table->unsignedSmallInteger('total_rooms')->default(1);

            $table->decimal('subtotal', 12, 2)->default(0);
            $table->decimal('tax_amount', 12, 2)->default(0);
            $table->decimal('discount_amount', 12, 2)->default(0);
            $table->decimal('total_amount', 12, 2)->default(0);

            $table->string('currency', 3)->default('MMK');

            // pending, confirmed, cancelled, completed
            $table->string('status')->default('pending');

            $table->text('special_requests')->nullable();
            $table->timestamp('booked_at')->nullable();

            $table->timestamps();
            $table->softDeletes();

            $table->index(['hotel_id', 'check_in', 'check_out']);
            $table->index(['user_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
