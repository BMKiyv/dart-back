<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateHotelCategorizationApplicationCommentsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('hotel_categorization_application_comments', function (Blueprint $table) {
            $table->uuid('uuid')->unique();
            $table->uuid('user_uuid');

            $table->uuid('categorization_application_uuid');
            $table->uuid('criterion_uuid');
            $table->text('message');

            $table->foreign('user_uuid')->references('role_uuid')->on('users')->cascadeOnDelete();
            $table->foreign('categorization_application_uuid')->references('uuid')->on('hotel_categorization_applications')->cascadeOnDelete();
            $table->foreign('criterion_uuid')->references('uuid')->on('hotel_categorization_criterias')->cascadeOnDelete();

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
        Schema::dropIfExists('hotel_categorization_application_comments');
    }
}
