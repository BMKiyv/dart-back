<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTourOperatorReportCriterionSelectOptionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('tour_operator_report_criterion_select_options', function (Blueprint $table) {
            $table->uuid('uuid')->unique();
            $table->uuid('criterion_uuid');
            $table->string('title');

            $table->foreign('criterion_uuid')->references('uuid')->on('tour_operator_report_criterias');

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
        Schema::dropIfExists('tour_operator_report_criterion_select_options');
    }
}
