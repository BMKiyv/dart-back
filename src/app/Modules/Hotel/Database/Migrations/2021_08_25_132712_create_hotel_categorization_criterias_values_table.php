<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateHotelCategorizationCriteriasValuesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('hotel_categorization_criterias_values', function (Blueprint $table) {
            $table->uuid('uuid')->unique();

            $table->uuid('categorization_application_uuid');
            $table->uuid('categorization_criterion_uuid');
            $table->text('value')->nullable();

            $table->foreign('categorization_application_uuid')->references('uuid')->on('hotel_categorization_applications')->cascadeOnDelete();
            $table->foreign('categorization_criterion_uuid')->references('uuid')->on('hotel_categorization_criterias')->cascadeOnDelete();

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
        Schema::dropIfExists('hotel_categorization_criterias_values');
    }
}
