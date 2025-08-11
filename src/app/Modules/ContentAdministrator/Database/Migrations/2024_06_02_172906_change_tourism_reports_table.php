<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

class ChangeTourismReportsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('tourism_reports', function ($table) {
            DB::statement("ALTER TABLE tourism_reports DROP CONSTRAINT tourism_reports_type_check;");
            DB::statement("ALTER TABLE IF EXISTS tourism_reports ADD CONSTRAINT tourism_reports_type_check CHECK (type::text = ANY (ARRAY['outbound_tourism'::character varying::text, 'inbound_tourism'::character varying::text, 'tax_revenues'::character varying::text]));");
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        //
    }
}
