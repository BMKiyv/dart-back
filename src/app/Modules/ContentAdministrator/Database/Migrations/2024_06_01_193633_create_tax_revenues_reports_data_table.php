<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTaxRevenuesReportsDataTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('tax_revenues_reports_data', function (Blueprint $table) {
            $table->uuid('uuid')->unique();
            $table->uuid('report_uuid');
            $table->string('state_katottg');
            $table->integer('types_tourism_activity_id');
            $table->integer('taxpayer_type_id')->nullable();
            $table->bigInteger('taxpayers_paid_count')->nullable();
            $table->float('sum')->nullable();
            $table->enum('quarter', [
                'first_quarter',
                'second_quarter',
                'third_quarter',
                'fourth_quarter',
            ]);
            $table->year('year');
            $table->dateTime('from_date');
            $table->dateTime('to_date');
            $table->date('date_of_receipt')->nullable();

            $table->foreign('report_uuid')->references('uuid')->on('tourism_reports');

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
        Schema::dropIfExists('tax_revenues_reports_data');
    }
}
