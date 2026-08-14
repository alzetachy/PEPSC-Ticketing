<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('ticket_transactions', function (Blueprint $table) {
            $table->id();

            $table->string('buyer_name');
            $table->string('phone', 20);

            $table->unsignedInteger('ticket_quantity');

            $table->unsignedBigInteger('unit_price');
            $table->unsignedBigInteger('total_price');

            $table->enum('payment_status', [
                'paid',
                'cancelled'
            ])->default('paid');

            $table->foreignId('created_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ticket_transactions');
    }
};