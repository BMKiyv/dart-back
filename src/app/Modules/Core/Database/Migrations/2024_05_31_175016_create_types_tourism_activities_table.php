<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use App\Modules\Core\Models\TypesTourismActivity;

class CreateTypesTourismActivitiesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('types_tourism_activities', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->string('name');
            $table->timestamps();
        });

        $initData = [
            [
                'name' => 'Дiяльнiсть готелiв i подiбних засобiв тимчасового розмiщування',
            ],
            [
                'name' => 'Дiяльнiсть засобiв розмiщування на перiод вiдпустки та iншого тимчасового проживання',
            ],
            [
                'name' => 'Надання мiсць кемпiнгами та стоянками для житлових автофургонiв i причепiв',
            ],
            [
                'name' => 'Дiяльнiсть iнших засобiв тимчасового розмiщування',
            ],
            [
                'name' => 'Дiяльнiсть туристичних агентств',
            ],
            [
                'name' => 'Дiяльнiсть туристичних операторiв',
            ],
            [
                'name' => 'Надходження туристичного збору',
            ],
        ];

        foreach($initData as $row) {
            TypesTourismActivity::create($row);
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('types_tourism_activities');
    }
}
