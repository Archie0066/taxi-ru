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
    Schema::create('cars', function (Blueprint $table) {
        $table->id();
        $table->foreignId('driver_id')->unique()->constrained('drivers')->onDelete('cascade');
        $table->string('brand');
        $table->string('model');
        $table->string('plate_number')->unique();
        $table->string('class'); // Эконом, Комфорт, Бизнес, Доставка
        $table->string('status')->default('свободен'); // свободен / занят / на ремонте
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cars');
    }
};
