<?php

namespace App\Modules\Core\Http\Requests;

use Illuminate\Http\JsonResponse;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Validation\ValidationException;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Foundation\Http\FormRequest as LaravelFormRequest;

class FormRequest extends LaravelFormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
     public function authorize(): bool
     {
         return true;
     }

    /**
     * Handle a failed validation attempt.
     *
     * @param  Validator $validator
     * @return void
     *
     * @throws HttpResponseException
     */
    protected function failedValidation(Validator $validator): void
    {
        $errors = (new ValidationException($validator))->errors();

        $this->throwValidationException($errors);
    }

    /**
     * Custom validation exception
     *
     * @param array $errors
     * @param int   $status
     *
     * @return void
     *
     * @throws HttpResponseException
     */
    public function throwValidationException(array $errors, int $status = JsonResponse::HTTP_UNPROCESSABLE_ENTITY): void
    {
        throw new HttpResponseException(
             response()->api(
                'The given data was invalid.',
                [],
                $errors,
                $status
            )
        );
    }
}
