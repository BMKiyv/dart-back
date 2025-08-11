<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddCertificateAgencyUuidToHotelCategorizationApplicationsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('hotel_categorization_applications', function (Blueprint $table) {
            $table->uuid('certification_agency_uuid')->nullable()->after('user_uuid');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('hotel_categorization_applications', function (Blueprint $table) {
            $table->dropColumn('certification_agency_uuid');
        });
    }
}
