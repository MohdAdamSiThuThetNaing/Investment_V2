<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePrizesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('prizes', function (Blueprint $table) {
            $table->id();
            $table->longText('name');
            $table->string('photo');
            $table->unsignedBigInteger('max_ticket');
            $table->unsignedBigInteger('price');
            $table->dateTime('open_date')->nullable();
            $table->longText('rules');
            $table->boolean('is_opened')->default(0)->comment('1 is opened');
            $table->softDeletes();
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
        Schema::disableForeignKeyConstraints();
        Schema::dropIfExists('prizes');
        Schema::enableForeignKeyConstraints();
    }
}
