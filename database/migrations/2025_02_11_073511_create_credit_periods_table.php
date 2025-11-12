<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCreditPeriodsTable extends Migration
{
    public function up()
    {
        Schema::create('credit_periods', function (Blueprint $table) {
            $table->id();
            $table->string('credit');
            $table->string('period');
            $table->string('status');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('credit_periods');
    }
}
