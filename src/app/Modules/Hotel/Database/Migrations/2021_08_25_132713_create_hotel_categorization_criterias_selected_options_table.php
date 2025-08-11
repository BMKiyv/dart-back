<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateHotelCategorizationCriteriasSelectedOptionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('hotel_categorization_criterias_selected_options', function (Blueprint $table) {
            $table->uuid('uuid')->unique();

            $table->uuid('criterion_value_uuid');
            $table->uuid('criterion_select_option_uuid');

            $table->foreign('criterion_value_uuid')->references('uuid')->on('hotel_categorization_criterias_values')->cascadeOnDelete();
            $table->foreign('criterion_select_option_uuid')->references('uuid')->on('hotel_categorization_criterion_select_options')->cascadeOnDelete();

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
        Schema::dropIfExists('hotel_categorization_criterias_selected_options');
    }
}
