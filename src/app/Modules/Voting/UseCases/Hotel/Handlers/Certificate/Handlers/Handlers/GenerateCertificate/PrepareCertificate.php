<?php

namespace App\Modules\Voting\UseCases\Hotel\Handlers\Certificate\Handlers\Handlers\GenerateCertificate;

use Silverslice\DocxTemplate\Template;
use App\Modules\Core\UseCases\CaseHandler;
use App\Modules\Hotel\Models\HotelCertificate;
use App\Modules\PresidingCommissioner\Models\PresidingCommissioner;
use App\Modules\Hotel\Models\Categorization\CreatedForm\CategorizationApplication;
use App\Modules\Voting\UseCases\Hotel\Handlers\Certificate\Handlers\Handlers\GetInitialDataAboutCertificate;

final class PrepareCertificate implements CaseHandler
{
    private string $path;
    private HotelCertificate $certificate;
    private CategorizationApplication $categorizationApplication;

    public function __construct(
        string                    $path,
        HotelCertificate          $certificate,
        CategorizationApplication $categorizationApplication
    )
    {
        $this->path = $path;
        $this->certificate = $certificate;
        $this->categorizationApplication = $categorizationApplication;
    }

    public function handle(): void
    {
        $data = $this->getDataForWritingCertificate();

        $template = new Template();
        $template->open(config('hotel_application_settings.path_to_template_of_certificate'));

        foreach ($data as $name => $value) {
            $template->replace($name, $value);
        }

        $template->save($this->path);
    }

    private function getDataForWritingCertificate(): array
    {
        $baseData = (new GetInitialDataAboutCertificate($this->categorizationApplication->getAttribute('uuid')))->handle();

        return [
            'certificate_number' => $this->certificate->getAttribute('certificate_number'),
            'certificate_series' => $this->certificate->getAttribute('certificate_series'),
            'registered_number' => $this->certificate->getAttribute('registered_number'),
            'certificate_term_start' => $this->certificate->getAttribute('certificate_term_start')->translatedFormat('d F Y'),
            'certificate_term_end' => $this->certificate->getAttribute('certificate_term_end')->translatedFormat('d F Y'),
            'service_type' => $this->certificate->getAttribute('service_type'),
            'star_category' => $this->buildFieldTheStarCategory($baseData['star_category']),
            'name_of_accommodation' => $baseData['name_of_accommodation'],
            'address' => $baseData['address'],
            'name_of_legal_entity' => $baseData['name_of_legal_entity'],
            'number_of_rooms' => $baseData['number_of_rooms'],
            'number_of_places' => $baseData['number_of_places'],
            'grounds_for_granting' => $this->certificate->getAttribute('grounds_for_granting'),
            'full_name_of_presiding_commissioner' => PresidingCommissioner::first()->getAttribute('full_name'),
        ];
    }

    private function buildFieldTheStarCategory(int $starCategory): string
    {
        $field = '';

        for ($i = 1; $i <= $starCategory; $i++) {
            $field .= '*';
        }

        if($starCategory === 1) {
            $field .= ' «1 зірка»';
        } elseif($starCategory === 5) {
            $field .= ' «5 зірок»';
        } else {
            $field .= " «{$starCategory} зірки»";
        }

        return $field;
    }
}
