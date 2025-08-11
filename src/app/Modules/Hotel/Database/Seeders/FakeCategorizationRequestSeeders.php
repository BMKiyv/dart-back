<?php

namespace App\Modules\Hotel\Database\Seeders;

use App\Modules\Hotel\Models\Categorization\CreatedForm\CategorizationApplication;
use App\Modules\Voting\Jobs\Hotel\InitVotingForHotelCategorizationJob;
use App\Modules\Core\Database\Seeders\BaseSeeder;
use App\Modules\Hotel\Models\Hotel;
use Illuminate\Support\Facades\DB;

final class FakeCategorizationRequestSeeders extends BaseSeeder
{
    protected string $moduleTitle = 'fake_hotel';

    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
//        DB::transaction(function () {
            $hotel_uuid = Hotel::first()->uuid;

//            if(CategorizationApplication::query()->where('user_uuid', $hotel_uuid)->exists()) {
//                return;
//            }

            $categorizationApplication = CategorizationApplication::create([
                'user_uuid' => $hotel_uuid,
                'filing_status' => CategorizationApplication::FILING_STATUS_THE_SUBMITTED,
                'review_status' => CategorizationApplication::REVIEW_STATUS_THE_WAITING_FOR_VOTING,
                'categorization_name' => 'increase in the number of stars',
                'voting_at' => now()->subYear(),
                'is_signed' => true,
            ]);

            InitVotingForHotelCategorizationJob::dispatch($categorizationApplication);
//        });
    }
}
