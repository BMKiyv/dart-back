<?php

namespace App\Modules\Dart\Mails\Hotel\CategorizationApplication;

use Illuminate\Support\Str;
use App\Modules\Core\Mails\BaseMail;
use App\Modules\Authorization\Models\User;
use App\Modules\Hotel\Models\Categorization\CreatedForm\CategorizationApplication;

final class HotelSubmittedACategorizationApplicationToDart extends BaseMail
{
    protected User $user;
    protected CategorizationApplication $categorizationApplication;

    public function __construct(User $user, CategorizationApplication $categorizationApplication)
    {
        $this->user = $user;
        $this->categorizationApplication = $categorizationApplication;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build(): HotelSubmittedACategorizationApplicationToDart
    {
        return $this->view('dart::mails.hotel.categorization_application.hotel_submitted_a_categorization_application_to_dart')->with([
            'user' => $this->user->toArray(),
            'hotel' => $this->categorizationApplication->getRelationValue('hotel')->toArray(),
            'url' => array_merge($this->getAssetsURls(), [
                'view_categorisation' => Str::replace('{uuid}', $this->categorizationApplication->getAttribute('uuid'), config('dart.link_to_hotel_categorization_application_for_dart'))
            ]),
        ]);
    }
}
