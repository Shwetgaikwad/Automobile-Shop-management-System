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
        Schema::create('service_departments', function (Blueprint $table) {
            $table->id(); // Auto-incrementing ID
            $table->string('departmentName'); // Department name
            $table->enum('status', ['active', 'inactive'])->default('active'); // Status field
            $table->timestamps(); // Created at and Updated at timestamps
        });
    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('service_departments');
    }
};
