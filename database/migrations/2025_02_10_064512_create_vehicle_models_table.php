<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::create('vehicle_models', function (Blueprint $table) {
        $table->id();
        $table->string('vehicle_type');
        $table->string('mileage')->nullable();
        $table->string('vehicle_make');
        $table->string('cylinder')->nullable();
        $table->string('fuel_type');
        $table->string('vehicle_model');
        $table->year('model_year');
        $table->string('engine')->nullable();
        $table->enum('status', ['active', 'inactive'])->default('active');
        $table->timestamps();
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vehicle_models');
    }
};
