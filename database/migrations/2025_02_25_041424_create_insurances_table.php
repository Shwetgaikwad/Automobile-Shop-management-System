<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
   // database/migrations/xxxx_xx_xx_xxxxxx_create_insurances_table.php

public function up()
{
    Schema::create('insurances', function (Blueprint $table) {
        $table->id();
        $table->string('insurance_code');
        $table->string('insurance_name');
        $table->string('address')->nullable();
        $table->string('country_name');
        $table->string('state_name');
        $table->string('city_name');
        $table->string('postal_code')->nullable();
        $table->string('contact_person');
        $table->string('designation');
        $table->string('email')->nullable();
        $table->string('fax_no')->nullable();
        $table->string('mobile');
        $table->enum('status', ['active', 'inactive'])->default('active');
        $table->timestamps();
    });
}

public function down()
{
    Schema::dropIfExists('insurances');
}

};
