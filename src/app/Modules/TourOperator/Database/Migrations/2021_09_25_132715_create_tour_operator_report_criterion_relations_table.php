<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTourOperatorReportCriterionRelationsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('tour_operator_report_criterion_relations', function (Blueprint $table) {
            $table->uuid('uuid')->unique();

            $table->uuid('parent_criterion_uuid');
            $table->uuid('child_criterion_uuid');

            $table->foreign('parent_criterion_uuid')->references('uuid')->on('tour_operator_report_criterias');
            $table->foreign('child_criterion_uuid')->references('uuid')->on('tour_operator_report_criterias');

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
        Schema::dropIfExists('tour_operator_report_criterion_relations');
    }
}
