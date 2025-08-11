<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateHotelCategorizationVotingParticipantsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('hotel_categorization_voting_participants', function (Blueprint $table) {
            $table->uuid('uuid')->unique();
            $table->uuid('user_uuid');
            $table->uuid('hotel_categorization_voting_uuid');
            $table->enum('vote', [
                'in_waiting',
                'upgrade',
                'downgrade',
                'declined',
                'revision',
            ]);
            $table->float('cost_of_vote');
            $table->dateTime('date_of_voting')->nullable();
            $table->foreign('user_uuid')->references('role_uuid')->on('users')->nullOnDelete();
            $table->foreign('hotel_categorization_voting_uuid')->references('uuid')->on('hotel_categorization_voting')->nullOnDelete();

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
        Schema::dropIfExists('hotel_categorization_voting_participants');
    }
}
