<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTourOperatorReportCommentsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('tour_operator_report_comments', function (Blueprint $table) {
            $table->uuid('uuid')->unique();
            $table->uuid('user_uuid');

            $table->uuid('report_uuid');
            $table->uuid('criterion_uuid');
            $table->text('message');

            $table->foreign('user_uuid')->references('role_uuid')->on('users');
            $table->foreign('report_uuid')->references('uuid')->on('tour_operator_reports');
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
        Schema::dropIfExists('tour_operator_report_a_comments');
    }
}
