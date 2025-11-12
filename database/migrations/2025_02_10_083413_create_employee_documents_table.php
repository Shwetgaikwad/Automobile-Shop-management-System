<?php


use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateEmployeeDocumentsTable extends Migration
{
    public function up()
    {
        Schema::create('employee_documents', function (Blueprint $table) {
            $table->id();
            $table->string('employee_name');
            $table->string('passport_no')->nullable();
            $table->string('place_of_issue')->nullable();
            $table->date('passport_expiry_date')->nullable();
            $table->string('nationality')->nullable();
            $table->date('passport_issue_date')->nullable();
            $table->string('passport_file')->nullable(); // for uploaded passport file
            $table->string('emirates_card_id')->nullable();
            $table->string('emirates_card_no')->nullable();
            $table->date('emirates_card_expiry_date')->nullable();
            $table->string('emirates_card_file')->nullable(); // for uploaded emirates card file
            $table->date('labour_card_expiry_date')->nullable();
            $table->string('labour_card_no')->nullable();
            $table->string('labour_card_file')->nullable(); // for uploaded labour card file
            $table->date('health_card_expiry_date')->nullable();
            $table->string('health_card_no')->nullable();
            $table->string('health_card_file')->nullable(); // for uploaded health card file
            $table->timestamps();
        });

}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('employee_documents');
    }
};
