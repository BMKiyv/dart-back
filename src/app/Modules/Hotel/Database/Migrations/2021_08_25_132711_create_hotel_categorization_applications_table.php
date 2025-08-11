<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateHotelCategorizationApplicationsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('hotel_categorization_applications', function (Blueprint $table) {
            $table->uuid('uuid')->unique();
            $table->bigIncrements('number');
            $table->jsonb('categorization_name');
            $table->uuid('user_uuid');
            $table->enum('filing_status', [
                'draft',
                'submitted',
            ]);
            $table->enum('review_status', [
                'waiting_for_submission',
                'pending_review',
                'waiting_for_voting',
                'waiting_for_voting_date',
                'waiting_for_voting_date_signed',
                'declined',
                'downgrade',
                'needs_improvement',
                'approved',
            ]);
            $table->boolean('is_signed')->default(false);
            $table->boolean('is_viewed')->default(false);
            $table->dateTime('applied_at')->nullable();
            $table->dateTime('voting_at')->nullable();
            $table->dateTime('submitted_at')->nullable();

            $table->foreign('user_uuid')->references('role_uuid')->on('users')->cascadeOnDelete();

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
        Schema::dropIfExists('hotel_categorization_applications');
    }
}
