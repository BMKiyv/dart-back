<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTourOperatorReportCriteriaRelationsWithInternalModelTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('tour_operator_report_criteria_relations_with_internal_model', function (Blueprint $table) {
            $table->uuid('uuid')->unique();
            $table->uuid('criteria_uuid');
            $table->string('column_name_from_tour_operator_model');

            $table->foreign('criteria_uuid')->references('uuid')->on('tour_operator_report_criterias')->cascadeOnDelete();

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
        Schema::dropIfExists('tour_operator_report_criteria_relations_with_internal_model');
    }
}
