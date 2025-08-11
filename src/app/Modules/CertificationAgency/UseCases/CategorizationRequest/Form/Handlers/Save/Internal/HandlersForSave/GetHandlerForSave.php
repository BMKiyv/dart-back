<?php

namespace App\Modules\CertificationAgency\UseCases\CategorizationRequest\Form\Handlers\Save\Internal\HandlersForSave;

use App\Modules\Core\UseCases\CaseHandler;
use App\Modules\Core\Http\Requests\FormRequest;

final class GetHandlerForSave implements CaseHandler
{
    private string $typeOfCriterion;

    private array $handlers = [
        'text' => SaveAsString::class,
        'textarea '=> SaveAsString::class,
        'rating' => SaveAsString::class,
        'number' => SaveAsString::class,
        'switcher' => SaveAsString::class,
        'select' => SaveAsFilterSelect::class,
        'image' => SaveAsFile::class,
        'images' => SaveAsFiles::class,
        'file' => SaveAsFile::class,
        'files' => SaveAsFiles::class,
    ];

    public function __construct(string $typeOfCriterion)
    {
        $this->typeOfCriterion = $typeOfCriterion;
    }

    public function handle(): string
    {
        try {
            $handle = $this->handlers[$this->typeOfCriterion];
        } catch (\ErrorException $exception) {
            (new FormRequest)->throwValidationException(['criterion' => 'Criteria type not found!']);
        }

        return $handle;
    }
}
