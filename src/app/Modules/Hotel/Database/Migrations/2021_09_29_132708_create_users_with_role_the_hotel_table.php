<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateUsersWithRoleTheHotelTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('users_with_role_the_hotel', function (Blueprint $table) {
            $table->uuid('uuid')->unique();
            $table->text('title')->nullable();
            $table->string('head_full_name')->nullable();
            $table->integer('star_category')->nullable();
            $table->string('name_of_legal_entity')->nullable();
            $table->string('code_main')->nullable();
            $table->string('code_main_department')->nullable();
            $table->string('code_rnokpp')->nullable();
            $table->enum('notes', [
                'valid_certificate',
                'suspended_certificate',
                'revoked_certificate',
            ])->nullable();
            $table->string('house_type')->nullable();
            $table->string('house_number')->nullable();
            $table->string('building_type')->nullable();
            $table->string('building_number')->nullable();
            $table->string('street')->nullable();
            $table->string('address')->nullable();
            $table->string('population_item')->nullable();
            $table->string('activity_kinds')->nullable();
            $table->string('record_number')->nullable();
            $table->string('registration')->nullable();
            $table->integer('subject_status')->nullable();
            $table->date('date_of_state_registration')->nullable();
            $table->string('subject_status_description')->nullable();
            $table->string('mail_address')->nullable();
            $table->text('qr_code')->nullable();
            $table->integer('number_of_single_rooms')->nullable();
            $table->integer('number_of_double_rooms')->nullable();
            $table->integer('number_of_triple_rooms')->nullable();
            $table->integer('number_of_quadruple_rooms')->nullable();
            $table->integer('number_of_more_rooms')->nullable();
            $table->integer('total_sum_number_rooms')->nullable();
            $table->integer('total_beds_quantity')->nullable();
            $table->integer('total_capacity')->nullable();
            $table->integer('total_number_of_service_personnel')->nullable();
            $table->integer('dstu')->nullable();
            $table->integer('state_id')->nullable();
            $table->integer('district_id')->nullable();
            $table->integer('settlement_id')->nullable();
            $table->boolean('is_registered')->default(false);

            $table->foreign('state_id')->references('id')->on('state');
            $table->foreign('district_id')->references('id')->on('districts');
            $table->foreign('settlement_id')->references('id')->on('settlements');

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
        Schema::dropIfExists('users_with_role_the_hotel');
    }
}
