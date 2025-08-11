<?php

namespace App\Modules\Authorization\UseCases\STD;

use App\Modules\TourOperator\Models\TourOperator;
use Illuminate\Support\Str;
use App\Modules\Core\UseCases\CaseHandler;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use App\Modules\Authorization\Models\HasQRCode;

final class GenerateQRCode implements CaseHandler
{
    private HasQRCode $role;

    public function __construct(HasQRCode $role)
    {
        $this->role = $role;
    }

    public function handle(): void
    {
        if ($this->role instanceof TourOperator) {
            $route = 'app.front_link_tour_operator';
        } else {
            $route = 'app.front_link_hotel';
        }

        $link = Str::replace('{uuid}', $this->role->uuid, config($route));

        $qr_code = (string) QrCode::format('svg')->generate($link);

        $this->role->update(['qr_code' => $qr_code]);
    }
}
