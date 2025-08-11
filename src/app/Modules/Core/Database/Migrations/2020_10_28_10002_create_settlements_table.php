<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateSettlementsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('settlements', static function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->enum('type', [
                'CAPITAL_CITY',
                'CITY',
                'URBAN',
                'SETTLEMENT',
                'VILLAGE',
            ]);
            $table->string('name');
            $table->string('public_name');
            $table->jsonb('post_code');
            $table->string('katottg');
            $table->string('koatuu')->nullable();
            $table->integer('district_id')->nullable();

            $table->foreign('district_id')->references('id')->on('districts');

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
        Schema::dropIfExists('settlements');
    }
}
