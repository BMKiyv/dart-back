<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateHotelCategorizationApplicationHistoryTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('hotel_categorization_application_history', function (Blueprint $table) {
            $table->uuid('uuid')->unique();

            $table->uuid('categorization_application_uuid');
            $table->uuid('user_uuid')->nullable();
            $table->string('old_status')->nullable();
            $table->string('new_status');

            $table->foreign('categorization_application_uuid')->references('uuid')->on('hotel_categorization_applications')->cascadeOnDelete();
            $table->foreign('user_uuid')->references('role_uuid')->on('users');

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
        Schema::dropIfExists('hotel_categorization_application_history');
    }
}
