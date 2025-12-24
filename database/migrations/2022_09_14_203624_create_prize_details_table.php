<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePrizeDetailsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('prize_details', function (Blueprint $table) {
            $table->id();
            $table->foreignId('prize_id')->constrained('prizes','id')->cascadeOnDelete()->cascadeOnUpdate();
            $table->string('name');
            $table->unsignedBigInteger('lucky_no')->nullable();
            $table->string('photo');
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
        Schema::dropIfExists('prize_details');
    }
}
