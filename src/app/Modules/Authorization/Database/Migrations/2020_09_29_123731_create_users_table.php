<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateUsersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('users', function (Blueprint $table) {
            $table->uuid('role_uuid')->unique();
            $table->string('email')->nullable()->unique();
            $table->string('password')->nullable();
            $table->enum('role', [
                'dart',
                'content_administrator',
                'access_administrator',
                'presiding_commissioner',
                'deputy_presiding_commissioner',
                'secretary_of_the_commission',
                'commissioner',
                'tour_operator',
                'hotel'
            ]);
            $table->boolean('is_active')->default(true);
            $table->boolean('is_has_ecp')->default(false);
            $table->boolean('is_activate_authorization_by_ecp')->default(false);
            $table->timestamps();

            $table->index(['role_uuid', 'role']);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('users');
    }
}
