<?php
// database/migrations/xxxx_xx_xx_xxxxxx_create_customer_types_table.php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
class CreateCustomerTypesTable extends Migration
{
public function up()
{
Schema::create('customer_types', function (Blueprint $table) {
$table->id();
$table->string('customer_type');
$table->enum('status', ['active', 'inactive'])->default('active');
$table->timestamps();
});
}
public function down()
{
Schema::dropIfExists('customer_types');
}
}
