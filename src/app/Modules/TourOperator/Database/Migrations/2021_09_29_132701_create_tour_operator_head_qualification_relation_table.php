<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTourOperatorHeadQualificationRelationTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('tour_operator_head_qualification_relation', function (Blueprint $table) {
            $table->uuid('tour_operator_uuid');
            $table->uuid('head_qualification_uuid');

            $table->foreign('tour_operator_uuid')->references('uuid')->on('users_with_role_tour_operator')->cascadeOnDelete();
            $table->foreign('head_qualification_uuid')->references('uuid')->on('tour_operator_head_qualification_options')->cascadeOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('tour_operator_head_qualification_relation');
    }
}
