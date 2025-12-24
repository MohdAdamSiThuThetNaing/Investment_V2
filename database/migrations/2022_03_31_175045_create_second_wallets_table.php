<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSecondWalletsTable extends Migration
{
    /**
     * Run the migrations.
     *      
     * @return void
     */
    public function up()
    {
        Schema::create('second_wallets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnUpdate()->cascadeOnUpdate();
            $table->string('wallet_no')->unique();
            $table->decimal('amount',15,4)->default(0);
            $table->enum('isReduceFees',[0,1])->comment('0 is No : 1 is Yes')->default(0);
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
        Schema::dropIfExists('second_wallets');
    }
}
