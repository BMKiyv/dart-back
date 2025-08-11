<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateHotelHallsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('hotel_halls', function (Blueprint $table) {
            $table->uuid('uuid')->unique();
            $table->uuid('hotel_uuid');
            $table->integer('hall_area');
            $table->integer('hall_capacity');

            $table->foreign('hotel_uuid')->references('uuid')->on('users_with_role_the_hotel')->nullOnDelete();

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
        Schema::dropIfExists('hotel_halls');
    }
}
