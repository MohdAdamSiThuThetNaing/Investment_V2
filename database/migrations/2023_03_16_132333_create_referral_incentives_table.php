<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateReferralIncentivesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('referral_incentives', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users','id')->cascadeOnUpdate()->cascadeOnDelete();
            $table->foreignId('from_user_id')->constrained('users','id')->cascadeOnUpdate()->cascadeOnDelete();
            $table->decimal('total_amount',15,4);
            $table->decimal('seventy_percent_amount',15,4);
            $table->decimal('thirty_percent_amount',15,4);
            $table->bigInteger('percent');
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
        Schema::dropIfExists('referral_incentives');
    }
}
