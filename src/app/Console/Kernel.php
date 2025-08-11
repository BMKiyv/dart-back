<?php

namespace App\Console;

use App\Modules\Hotel\Jobs\EDR\UpdateEDRHotelsDataJob;
use App\Modules\TourOperator\Jobs\EDR\UpdateEDRTourOperatorsDataJob;
use Illuminate\Console\Scheduling\Schedule;
use App\Modules\Voting\Jobs\Hotel\CloseVotingJob;
use App\Modules\Voting\Jobs\Hotel\PrepareVotingToStartJob;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;
use App\Modules\Core\Elasticsearch\HandlersOfIndex\CreateElasticsearchIndex\ArtisanCommand as CreateElasticsearchIndex;

class Kernel extends ConsoleKernel
{
    /**
     * The Artisan commands provided by your application.
     *
     * @var array
     */
    protected $commands = [
        CreateElasticsearchIndex::class,
    ];

    /**
     * Define the application's command schedule.
     *
     * @param  \Illuminate\Console\Scheduling\Schedule  $schedule
     * @return void
     */
    protected function schedule(Schedule $schedule)
    {
        $schedule->job(PrepareVotingToStartJob::class)->everyMinute();
        $schedule->job(CloseVotingJob::class)->everyMinute();

        $schedule->job(UpdateEDRTourOperatorsDataJob::class)->dailyAt('03:00');
        $schedule->job(UpdateEDRHotelsDataJob::class)->dailyAt('04:00');
    }

    /**
     * Register the commands for the application.
     *
     * @return void
     */
    protected function commands()
    {
        require base_path('routes/console.php');
    }
}
