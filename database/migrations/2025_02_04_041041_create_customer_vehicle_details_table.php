<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
  // database/migrations/2025_02_03_create_customer_vehicle_details_table.php

  public function up()
  {
      Schema::create('customer_vehicle_details', function (Blueprint $table) {
          $table->id();
          $table->string('customer_name');
          $table->string('customer_mobile');
          $table->string('email')->nullable();
          $table->text('address')->nullable();
          $table->string('vehicle_no');
          $table->string('vehicle_model');
          $table->string('vehicle_make');
          $table->string('vehicle_chassis');
          $table->date('service_due_date')->nullable();
          $table->string('engine_no')->nullable();
          $table->date('reg_date')->nullable();
          $table->enum('status', ['active', 'inactive'])->default('active'); // Enum type for status
          $table->timestamps();
      });
  }


public function down()
{
    Schema::dropIfExists('customer_vehicle_details');
}

};
