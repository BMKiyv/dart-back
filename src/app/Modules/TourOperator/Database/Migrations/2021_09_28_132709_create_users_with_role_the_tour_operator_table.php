<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateUsersWithRoleTheTourOperatorTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('users_with_role_tour_operator', function (Blueprint $table) {
            $table->uuid('uuid')->unique();
            $table->string('head_full_name')->nullable();
            $table->string('license_number')->nullable();
            $table->string('license_file_number')->nullable();
            $table->string('decision_number')->nullable();
            $table->date('date_of_decision')->nullable();
            $table->string('inn_of_licensee')->nullable();
            $table->string('licensee')->nullable();
            $table->string('location_of_the_activity')->nullable();
            $table->string('financial_support_of_the_tour_operator')->nullable();
            $table->string('financial_support_guarantee_amount')->nullable();
            $table->date('financial_support_guarantee_expiry_date')->nullable();
            $table->integer('experience_of_the_supervisor')->nullable();
            $table->string('diploma_series')->nullable();
            $table->string('diploma_number')->nullable();
            $table->string('name_of_insurance')->nullable();
            $table->string('code_main')->nullable();
            $table->string('code_rnokpp')->nullable();
            $table->string('house_type')->nullable();
            $table->string('house_number')->nullable();
            $table->string('building_type')->nullable();
            $table->string('building_number')->nullable();
            $table->integer('total_average_employees')->nullable();
            $table->text('street')->nullable();
            $table->string('population_item')->nullable();
            $table->string('name_of_legal_entity')->nullable();
            $table->string('activity_kinds')->nullable();
            $table->string('record_number')->nullable();
            $table->string('registration')->nullable();
            $table->string('subject_status')->nullable();
            $table->date('date_of_state_registration')->nullable();
            $table->string('subject_status_description')->nullable();
            $table->string('mail_address')->nullable();
            $table->text('qr_code')->nullable();
            $table->integer('state_id')->nullable();
            $table->integer('district_id')->nullable();
            $table->integer('settlement_id')->nullable();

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
        Schema::dropIfExists('users_with_role_tour_operator');
    }
}
