<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTourOperatorAvailabilityInformationRelationTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('tour_operator_availability_information_relation', function (Blueprint $table) {
            $table->uuid('tour_operator_uuid');
            $table->uuid('availability_information_option_uuid');

            $table->foreign('tour_operator_uuid')->references('uuid')->on('users_with_role_tour_operator')->cascadeOnDelete();
            $table->foreign('availability_information_option_uuid')->references('uuid')->on('tour_operator_availability_information_option')->cascadeOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('tour_operator_availability_information_option');
    }
}
