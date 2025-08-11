<?php

namespace App\Modules\Hotel\Observers;

use Illuminate\Support\Facades\Auth;
use App\Modules\Hotel\Models\Categorization\CreatedForm\CategorizationApplication;

final class CategorizationApplicationObserver
{
    public function created(CategorizationApplication $categorizationApplication)
    {
        $categorizationApplication->history()->create([
            'user_uuid' => Auth::id(),
            'new_status' => $categorizationApplication->getAttribute('review_status')
        ]);
    }

    public function updated(CategorizationApplication $categorizationApplication)
    {
        if($categorizationApplication->isDirty('review_status')) {
            $categorizationApplication->history()->create([
                'user_uuid' => @Auth::id(),
                'old_status' => $categorizationApplication->getOriginal('review_status'),
                'new_status' => $categorizationApplication->getAttribute('review_status'),
            ]);
        }
    }
}
