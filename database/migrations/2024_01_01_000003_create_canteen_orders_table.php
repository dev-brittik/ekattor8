<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCanteenOrdersTable extends Migration
{
    public function up()
    {
        Schema::create('canteen_orders', function (Blueprint $table) {
            $table->id();
            $table->integer('school_id');
            $table->integer('student_id');
            $table->string('order_number', 20)->unique();
            $table->decimal('total_amount', 10, 2);
            $table->tinyInteger('status')->default(0); // 0=Pending, 1=Completed, 2=Cancelled
            $table->text('note')->nullable();
            $table->integer('ordered_by')->nullable();
            $table->integer('timestamp');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('canteen_orders');
    }
}
