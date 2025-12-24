<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateRanksTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ranks', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->integer('is_yplan')->default(0);
            $table->integer('is_ic')->default(0);
            $table->integer('is_supervisor')->default(0);
            $table->integer('is_manager')->default(0);
            $table->integer('is_general_manager')->default(0);
            $table->integer('is_director')->default(0);
            $table->integer('is_president')->default(0);
            $table->integer('is_owner')->default(0);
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
        Schema::dropIfExists('ranks');
    }
}
