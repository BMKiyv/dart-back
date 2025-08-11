<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateNewsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('news', function (Blueprint $table) {
            $table->uuid('uuid')->unique();
            $table->string('name');
            $table->text('text');
            $table->jsonb('tags')->nullable();
            $table->boolean('main')->default(false);
            $table->uuid('author_uuid');

            $table->foreign('author_uuid')->references('uuid')->on('users_with_role_the_content_administrator');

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
        Schema::dropIfExists('news');
    }
}
