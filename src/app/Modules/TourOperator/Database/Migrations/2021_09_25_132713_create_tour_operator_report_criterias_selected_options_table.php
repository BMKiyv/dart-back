<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTourOperatorReportCriteriasSelectedOptionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('tour_operator_report_criterias_selected_options', function (Blueprint $table) {
            $table->uuid('uuid')->unique();

            $table->uuid('criterion_value_uuid');
            $table->uuid('criterion_select_option_uuid');

            $table->foreign('criterion_value_uuid')->references('uuid')->on('tour_operator_report_criterias_values')->cascadeOnDelete();
            $table->foreign('criterion_select_option_uuid')->references('uuid')->on('tour_operator_report_criterion_select_options')->cascadeOnDelete();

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
        Schema::dropIfExists('tour_operator_report_criterias_selected_options');
    }
}
