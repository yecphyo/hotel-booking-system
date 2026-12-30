<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->id();

            $table->foreignId('booking_id')
                ->constrained()
                ->restrictOnDelete();

            $table->string('payment_reference')->unique();
            $table->string('transaction_id')->nullable()->index();

            $table->string('payment_method');
            // cash, bank_transfer, card, mobile_wallet

            $table->decimal('amount', 12, 2);
            $table->string('currency', 3)->default('MMK');

            // pending, paid, failed, refunded
            $table->string('status')->default('pending');

            $table->timestamp('paid_at')->nullable();
            $table->text('notes')->nullable();

            $table->timestamps();

            $table->index(['booking_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
