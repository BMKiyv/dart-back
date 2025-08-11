<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateUsersWithRoleTheSecretaryOfTheCommissionTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('users_with_role_secretary_of_the_commission', function (Blueprint $table) {
            $table->uuid('uuid')->unique();
            $table->string('full_name')->nullable();
            $table->string('department')->nullable();
            $table->string('position')->nullable();
            $table->string('working_phone_number')->nullable();
            $table->string('working_email')->nullable();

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
        Schema::dropIfExists('users_with_role_secretary_of_the_commission');
    }
}
