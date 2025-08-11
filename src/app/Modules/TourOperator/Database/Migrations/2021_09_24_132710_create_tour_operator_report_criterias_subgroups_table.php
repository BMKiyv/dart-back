<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTourOperatorReportCriteriasSubgroupsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('tour_operator_report_criterias_subgroups', function (Blueprint $table) {
            $table->uuid('uuid')->unique();
            $table->jsonb('title');
            $table->boolean('level')->nullable();
            $table->integer('order_position')->unsigned();
            $table->uuid('group_uuid');

            $table->foreign('group_uuid')->references('uuid')->on('tour_operator_report_criterias_groups');

            $table->softDeletes();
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
        Schema::dropIfExists('tour_operator_report_criterias_subgroups');
    }
}
