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
        Schema::create('shipments', function (Blueprint $table) {
    $table->id();
    $table->string('tracking_no')->unique();
    $table->string('sender_name');
    $table->string('receiver_name');
    $table->string('receiver_email')->nullable();
    $table->string('receiver_phone')->nullable();
    $table->string('origin');
    $table->string('destination');
    $table->string('current_location')->nullable();
    $table->decimal('weight', 10, 2)->nullable();
    $table->date('delivery_date')->nullable();
    $table->enum('status', [
        'created',
        'picked_up',
        'processing',
        'in_transit',
        'arrived_hub',
        'on_hold',
        'payment_confirmed',
        'out_for_delivery',
        'delivered',
        'cancelled'
    ])->default('created');
    $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('shipments');
    }
};
