<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateHotelCertificatesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('hotel_certificates', function (Blueprint $table) {
            $table->uuid('uuid')->unique();
            $table->uuid('hotel_uuid');
            $table->uuid('categorization_application_uuid')->nullable();
            $table->text('title')->nullable();
            $table->string('certificate_series')->nullable();
            $table->integer('certificate_number')->nullable();
            $table->string('registered_number')->nullable();
            $table->string('certificate_validity');
            $table->date('certificate_term_start');
            $table->date('certificate_term_end');
            $table->enum('notes', [
                'valid_certificate',
                'suspended_certificate',
                'revoked_certificate',
            ])->nullable();
            $table->string('service_type')->nullable();
            $table->string('grounds_for_granting')->nullable();

            $table->foreign('hotel_uuid')->references('uuid')->on('users_with_role_the_hotel');
            $table->foreign('categorization_application_uuid')->references('uuid')->on('hotel_categorization_applications');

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
        Schema::dropIfExists('hotel_certificates');
    }
}
