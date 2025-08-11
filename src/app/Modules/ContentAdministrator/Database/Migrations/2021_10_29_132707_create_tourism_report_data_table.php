<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTourismReportDataTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('tourism_report_data', function (Blueprint $table) {
            $table->uuid('uuid')->unique();
            $table->uuid('report_uuid');
            $table->integer('country_id');
            $table->bigInteger('number_of_tourists');
            $table->decimal('growth_percentage', 12, 4)->nullable();
            $table->enum('type', [
                'outbound_tourism',
                'inbound_tourism',
            ]);
            $table->enum('quarter', [
                'first_quarter',
                'second_quarter',
                'third_quarter',
                'fourth_quarter',
            ]);
            $table->year('year');
            $table->dateTime('from_date');
            $table->dateTime('to_date');

            $table->foreign('report_uuid')->references('uuid')->on('tourism_reports');
            $table->foreign('country_id')->references('id')->on('countries');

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
        Schema::dropIfExists('tourism_report_data');
    }
}
