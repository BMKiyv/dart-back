<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTourOperatorReportHistoryTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('tour_operator_report_history', function (Blueprint $table) {
            $table->uuid('uuid')->unique();

            $table->uuid('report_uuid');
            $table->uuid('user_uuid');
            $table->string('old_status')->nullable();
            $table->string('new_status');

            $table->foreign('report_uuid')->references('uuid')->on('tour_operator_reports')->cascadeOnDelete();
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
        Schema::dropIfExists('tour_operator_report_history');
    }
}
