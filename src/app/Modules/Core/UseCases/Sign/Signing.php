<?php

namespace App\Modules\Core\UseCases\Sign;

use Illuminate\Support\Facades\Auth;
use App\Modules\Core\UseCases\CaseHandler;
use App\Modules\Core\Models\LogOfSigningByECP;
use App\Modules\Core\Http\Requests\FormRequest;
use App\Modules\Authorization\Models\UserAuthorizationByECP;
use App\Modules\Authorization\UseCases\Authorization\Handlers\GetUniqueCodeFromECP;

final class Signing implements CaseHandler
{
    private string $rawSign;

    private string $description;
    private string $modelOfSigning;
    private ?string $modelOfSigningUUID;

    private string $uniqueCodeFromECP;
    private string $uniqueCodeOfAuthUser;

    public function __construct(string $rawSign)
    {
        $this->rawSign = $rawSign;
    }

    public function handle(): void
    {
        $this->prepareUniqueCodeFromECP();
        $this->prepareUniqueCodeOfAuthUser();

        if($this->uniqueCodeFromECP !== $this->uniqueCodeOfAuthUser) {
            $this->throwException('ECP key mismatch!');
        }

        $this->loggingSigningByECP();
    }

    public function setDataOfModel(
        string $modelOfSigning,
        string $modelOfSigningUUID,
        string $description = null
    ): Signing
    {
        $this->description = $description;
        $this->modelOfSigning = $modelOfSigning;
        $this->modelOfSigningUUID = $modelOfSigningUUID;

        return $this;
    }

    private function prepareUniqueCodeFromECP(): void
    {
        $this->uniqueCodeFromECP = (new GetUniqueCodeFromECP($this->rawSign))->handle();
    }

    private function prepareUniqueCodeOfAuthUser(): void
    {
        $uniqueCodeOfAuthUser = UserAuthorizationByECP::where('user_uuid', Auth::id())->value('key');

        if($uniqueCodeOfAuthUser) {
            $this->uniqueCodeOfAuthUser = $uniqueCodeOfAuthUser;
        } else {
            $this->throwException('You need to register a ECP key!');
        }
    }

    private function loggingSigningByECP(): void
    {
        LogOfSigningByECP::create([
            'user_uuid' => Auth::id(),
            'unique_key' => $this->uniqueCodeOfAuthUser,
            'model_of_signing' => $this->modelOfSigning,
            'model_of_signing_uuid' => $this->modelOfSigningUUID,
            'description' => $this->description
        ]);
    }

    private function throwException(string $error): void
    {
        (new FormRequest)->throwValidationException([
            'ecp' => $error
        ]);
    }
}
