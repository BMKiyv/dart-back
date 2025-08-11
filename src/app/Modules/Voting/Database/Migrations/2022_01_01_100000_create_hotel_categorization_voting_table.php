<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateHotelCategorizationVotingTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('hotel_categorization_voting', function (Blueprint $table) {
            $table->uuid('uuid')->unique();
            $table->uuid('hotel_categorization_application_uuid');
            $table->bigIncrements('number');
            $table->enum('status', [
                'scheduled',
                'declined',
                'in_progress',
                'finished_waiting_for_sign',
                'finished_signed',
            ]);
            $table->enum('result', [
                'undefined',
                'upgrade',
                'declined',
                'revision',
                'downgrade',
            ]);
            $table->dateTime('start_date');
            $table->dateTime('end_date');

            $table->foreign('hotel_categorization_application_uuid')->references('uuid')->on('hotel_categorization_applications');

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
        Schema::dropIfExists('hotel_categorization_voting');
    }
}
