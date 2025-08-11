<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTourOperatorReportsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('tour_operator_reports', function (Blueprint $table) {
            $table->uuid('uuid')->unique();
            $table->bigIncrements('number');
            $table->jsonb('name');
            $table->uuid('user_uuid');
            $table->enum('filing_status', [
                'draft',
                'submitted',
            ]);
            $table->enum('review_status', [
                'waiting_for_submission',
                'pending_review',
                'needs_improvement',
                'approved',
            ]);
            $table->dateTime('signed_at')->nullable();
            $table->boolean('is_viewed')->default(false);

            $table->foreign('user_uuid')->references('role_uuid')->on('users');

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
        Schema::dropIfExists('tour_operator_reports');
    }
}
