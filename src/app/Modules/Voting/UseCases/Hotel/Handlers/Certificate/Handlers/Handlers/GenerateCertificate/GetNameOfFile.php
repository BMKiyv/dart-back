<?php

namespace App\Modules\Voting\UseCases\Hotel\Handlers\Certificate\Handlers\Handlers\GenerateCertificate;

use App\Modules\Core\UseCases\CaseHandler;
use App\Modules\Hotel\Models\Hotel;

final class GetNameOfFile implements CaseHandler
{
    private Hotel $hotel;

    public function __construct(Hotel $hotel)
    {
        $this->hotel = $hotel;
    }

    public function handle(): string
    {
        return 'Свідоцтво ' . $this->hotel->getAttribute('name_of_legal_entity') . '.docx';
    }
}
