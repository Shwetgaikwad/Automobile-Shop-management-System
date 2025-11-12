<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateEmployeesTable extends Migration
{
    public function up()
    {
        Schema::create('employees', function (Blueprint $table) {
            $table->id();
            $table->string('empcode');
            $table->string('empname');
            $table->string('gender');
            $table->date('dob');
            $table->string('maritalStatus');
            $table->string('companyname');
            $table->string('department');
            $table->date('joining_date');
            $table->string('reportingto');
            $table->string('branch');
            $table->string('designation');
            $table->string('workemail');
            $table->decimal('salary', 10, 2);
            $table->string('mobile1');
            $table->string('email')->nullable();
            $table->string('state');
            $table->text('address');
            $table->string('mobile2')->nullable();
            $table->string('country');
            $table->string('city');
            $table->string('bank_name')->nullable();
            $table->string('account_no')->nullable();
            $table->string('username');
            $table->string('password');
            $table->string('status');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('employees');
    }
}
