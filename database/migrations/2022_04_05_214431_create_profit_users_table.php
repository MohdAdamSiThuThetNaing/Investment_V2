<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateProfitUsersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('profit_users', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users','id')->cascadeOnUpdate()->cascadeOnUpdate();
            $table->bigInteger('plan_id');
            $table->bigInteger('plan_user_id')->nullable();
            $table->bigInteger('invest_money');
            $table->decimal('profit',15,4);
            $table->dateTime('invest_date');
            //new update
            $table->bigInteger('percent')->default(15);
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
        Schema::dropIfExists('profit_users');
    }
}
