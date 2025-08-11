<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateUsersWithRoleTheCertificationAgencyTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('users_with_role_the_certification_agency', function (Blueprint $table) {
            $table->uuid('uuid')->unique();
            $table->string('full_name')->nullable();
            $table->string('phone')->nullable();
            $table->string('working_email')->nullable();
            $table->string('edrpou')->nullable();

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
        Schema::dropIfExists('users_with_role_the_certification_agency');
    }
}
