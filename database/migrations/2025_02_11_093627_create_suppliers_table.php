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
        Schema::create('suppliers', function (Blueprint $table) {
            $table->id();
            $table->string('supplier_code')->unique();
            $table->string('company_name');
            $table->string('first_name')->nullable();
            $table->string('last_name')->nullable();
            $table->string('display_as');
            $table->string('address1')->nullable();
            $table->string('country');
            $table->string('state');
            $table->string('town_city');
            $table->string('postal_code')->nullable();
            $table->string('sale_vat_no')->nullable();
            $table->decimal('credit_limit', 10, 2)->nullable();
            $table->string('credit_period')->nullable();
            $table->string('mobile1');
            $table->string('fax_no')->nullable();
            $table->string('email')->nullable();
            $table->string('mobile2')->nullable();
            $table->string('landline')->nullable();
            $table->string('website')->nullable();
            $table->enum('payment_mode', ['credit', 'cash']);
            $table->string('account_number')->nullable();
            $table->enum('status', ['active', 'inactive'])->default('active');
            $table->string('bank_name')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('suppliers');
    }

};
