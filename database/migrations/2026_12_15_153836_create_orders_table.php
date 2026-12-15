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
    Schema::create('orders', function (Blueprint $table) {
        $table->id();
        $table->foreignId('passenger_id')->nullable()->constrained('passengers')->nullOnDelete();
        $table->foreignId('driver_id')->nullable()->constrained('drivers')->nullOnDelete();
        $table->foreignId('tariff_id')->constrained('tariffs');
        $table->string('pickup_address');
        $table->string('destination_address');
        $table->string('class');
        $table->decimal('price', 10, 2);
        $table->string('status')->default('новый'); // новый / назначен / в пути / завершён / отменён
        $table->string('guest_phone')->nullable();
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
