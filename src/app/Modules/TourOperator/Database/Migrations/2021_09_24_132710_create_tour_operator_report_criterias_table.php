<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTourOperatorReportCriteriasTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('tour_operator_report_criterias', function (Blueprint $table) {
            $table->uuid('uuid')->unique();
            $table->uuid('subgroup_uuid');
            $table->jsonb('title');
            $table->enum('type', [
                'text',
                'textarea',
                'rating',
                'number',
                'switcher',
                'select',
                'image',
                'images',
                'file',
                'files',
            ]);
            $table->string('classnames')->nullable();
            $table->string('mask')->nullable();
            $table->integer('order_position')->unsigned();
            $table->jsonb('validation');

            $table->foreign('subgroup_uuid')->references('uuid')->on('tour_operator_report_criterias_subgroups');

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
        Schema::dropIfExists('tour_operator_report_criterias');
    }
}
