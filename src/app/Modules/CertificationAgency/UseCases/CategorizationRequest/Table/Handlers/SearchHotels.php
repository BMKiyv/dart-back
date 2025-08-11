<?php

namespace App\Modules\CertificationAgency\UseCases\CategorizationRequest\Table\Handlers;

use App\Modules\Core\UseCases\CaseHandler;
use App\Modules\Hotel\Models\Hotel;
use Illuminate\Database\Eloquent\Collection;

final class SearchHotels implements CaseHandler
{
    private string $q;

    public function __construct(string $q)
    {
        $this->q = $q;
    }

    public function handle(): Collection
    {
        return Hotel::where('title', 'LIKE', "%{$this->q}%")
        ->orWhere('code_main', $this->q)
        ->get();
    }
}
