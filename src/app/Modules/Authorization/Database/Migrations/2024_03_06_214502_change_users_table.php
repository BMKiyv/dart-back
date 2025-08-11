<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

class ChangeUsersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('users', function ($table) {
            DB::statement("ALTER TABLE users DROP CONSTRAINT users_role_check;");
            DB::statement("ALTER TABLE IF EXISTS users ADD CONSTRAINT users_role_check CHECK (role::text = ANY (ARRAY['dart'::character varying::text, 'content_administrator'::character varying::text, 'access_administrator'::character varying::text, 'presiding_commissioner'::character varying::text, 'deputy_presiding_commissioner'::character varying::text, 'secretary_of_the_commission'::character varying::text, 'commissioner'::character varying::text, 'tour_operator'::character varying::text, 'hotel'::character varying::text, 'certification_agency'::character varying::text]));");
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
