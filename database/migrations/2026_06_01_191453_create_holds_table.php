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
        Schema::create('holds', function (Blueprint $table) {

    $table->id();
    $table->foreignId('shipment_id')
          ->constrained()
          ->cascadeOnDelete();
    $table->foreignId('gateway_id')
          ->nullable()
          ->constrained('payment_gateways')
          ->nullOnDelete();
    $table->text('reason');
    $table->decimal('amount', 15, 2);
    $table->enum('payment_status', [
        'pending',
        'approved',
        'rejected'
    ])->default('pending');
    $table->timestamps();
     });
    }
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('holds');
    }
};
