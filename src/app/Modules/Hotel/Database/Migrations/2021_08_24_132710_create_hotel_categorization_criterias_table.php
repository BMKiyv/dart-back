<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateHotelCategorizationCriteriasTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('hotel_categorization_criterias', function (Blueprint $table) {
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
            $table->integer('order_position')->unsigned();
            $table->string('classnames')->nullable();
            $table->string('mask')->nullable();
            $table->jsonb('validation');

            $table->foreign('subgroup_uuid')->references('uuid')->on('hotel_categorization_criterias_subgroups')->cascadeOnDelete();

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
        Schema::dropIfExists('hotel_categorization_criterias');
    }
}
