<?php

namespace App\Modules\CertificationAgency\UseCases\CategorizationRequest\Form\Handlers;

use Illuminate\Container\Container;
use App\Modules\Core\UseCases\CaseHandler;
use Illuminate\Database\Eloquent\Collection;
use App\Modules\Hotel\Models\Categorization\CategorizationGroup;
use App\Modules\Hotel\Models\Categorization\CreatedForm\CategorizationApplication;
use App\Modules\CertificationAgency\Presenters\Categorization\StructureForRenderingForm\CategorizationGroupPresenter;

final class GetStructureForRenderingForm implements CaseHandler
{
    private ?string $categorizationApplicationUUID;

    public function __construct(?string $categorizationApplicationUUID = null)
    {
        $this->categorizationApplicationUUID = $categorizationApplicationUUID;
    }

    public function handle(): Collection
    {
        $this->showForCreatedTheCategorizationApplication();

        return (new CategorizationGroup)
            ->setPresenterClass(CategorizationGroupPresenter::class)
            ->newQuery()
            ->orderBy('order_position')
            ->showForCreatedApplication()
            ->get();
    }

    private function showForCreatedTheCategorizationApplication()
    {
        if($this->categorizationApplicationUUID) {
            if($categorizationApplication = CategorizationApplication::find($this->categorizationApplicationUUID)) {
                $dateOfCreatedCategorizationApplication = $categorizationApplication->getAttribute('created_at')->toDateTimeString();

                Container::getInstance()->alias($dateOfCreatedCategorizationApplication, 'hotel_date_of_created_application');
            }
        }
    }
}
