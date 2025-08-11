<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateResearchFilesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('research_files', function (Blueprint $table) {
            $table->uuid('uuid')->unique();
            $table->uuid('author_uuid');
            $table->string('title');
            $table->string('type');

            $table->foreign('author_uuid')->references('role_uuid')->on('users');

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
        Schema::dropIfExists('research_files');
    }
}
