<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateOrdersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('order_id');
            $table->bigInteger('user_id');
            $table->string('note')->nullable();
            $table->unsignedBigInteger('township_id')->nullable();
            $table->longText('address')->nullable();
            $table->text('currency')->nullable();
            $table->enum('status',[0,1,2,3,4])->default(0)->comment('confirm,prepared,delivered,complete,cancel');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('orders');
    }
}
