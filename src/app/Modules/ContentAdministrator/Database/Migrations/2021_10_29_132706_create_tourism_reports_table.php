<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTourismReportsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('tourism_reports', function (Blueprint $table) {
            $table->uuid('uuid')->unique();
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
        Schema::dropIfExists('tourism_reports');
    }
}
