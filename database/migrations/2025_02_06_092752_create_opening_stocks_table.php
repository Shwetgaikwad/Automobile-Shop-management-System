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
        Schema::create('opening_stocks', function (Blueprint $table) {
            $table->id();
            $table->string('branch');
            $table->string('category_name');
            $table->string('sub_category_name');
            $table->string('item');
            $table->integer('quantity');
            $table->integer('current_stock')->nullable();
            $table->date('date');
            $table->string('item_type');
            $table->string('location');
            $table->timestamps();
        });
    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    
    {
        Schema::dropIfExists('opening_stocks');
    }
};
