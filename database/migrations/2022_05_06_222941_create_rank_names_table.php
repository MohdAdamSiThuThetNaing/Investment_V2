<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateRankNamesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('rank_names', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('user_id')->constrained('users','id')->cascadeOnDelete();
            $table->bigInteger('yplanCount')->default(0);
            $table->bigInteger('IC')->default(0);
            $table->bigInteger('Supervisor')->default(0);
            $table->bigInteger('Manager')->default(0);
            $table->bigInteger('General_Manager')->default(0);
            $table->bigInteger('Director')->default(0);
            $table->bigInteger('President')->default(0);
            $table->bigInteger('Owner')->default(0);
            $table->bigInteger('one_time_bonus')->default(0);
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
        Schema::dropIfExists('rank_names');
    }
}
