<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateLevelInvestmentsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('level_investments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users','id')->cascadeOnUpdate()->cascadeOnDelete();
            $table->unsignedBigInteger('level_one')->default(0);
            $table->unsignedBigInteger('level_two')->default(0);
            $table->unsignedBigInteger('level_three')->default(0);
            $table->unsignedBigInteger('level_four')->default(0);
            $table->unsignedBigInteger('level_five')->default(0);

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
        Schema::dropIfExists('level_investments');
    }
}
