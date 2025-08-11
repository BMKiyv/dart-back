<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateRegistryTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('registry', function (Blueprint $table) {
            $table->uuid('uuid')->unique();
            $table->enum('type', [
                'hotel',
                'tour_operator',
            ]);
            $table->text('name')->nullable();
            $table->string('state')->nullable();
            $table->string('settlement')->nullable();
            $table->string('code_edrpou')->nullable();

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
        Schema::dropIfExists('registry');
    }
}
