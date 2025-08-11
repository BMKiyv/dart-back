<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateLogsOfSigningByECPTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('logs_of_signing_by_ecp', static function (Blueprint $table) {
            $table->uuid('uuid')->primary();
            $table->uuid('user_uuid');
            $table->string('model_of_signing')->nullable();
            $table->uuid('model_of_signing_uuid')->nullable();
            $table->string('description')->nullable();
            $table->string('unique_key');

            $table->foreign('user_uuid')->references('role_uuid')->on('users');
            $table->index(['model_of_signing', 'model_of_signing_uuid']);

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
        Schema::dropIfExists('logs_of_signing_by_ecp');
    }
}
