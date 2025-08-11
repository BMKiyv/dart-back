<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateHotelCategorizationCriteriasSubgroupsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('hotel_categorization_criterias_subgroups', function (Blueprint $table) {
            $table->uuid('uuid')->unique();
            $table->jsonb('title');
            $table->boolean('level')->nullable();
            $table->integer('order_position')->unsigned();
            $table->uuid('group_uuid');

            $table->foreign('group_uuid')->references('uuid')->on('hotel_categorization_criterias_groups')->cascadeOnDelete();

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
        Schema::dropIfExists('hotel_categorization_criterias_subgroups');
    }
}
