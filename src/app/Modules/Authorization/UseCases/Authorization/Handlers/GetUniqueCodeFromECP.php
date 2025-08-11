<?php

namespace App\Modules\Authorization\UseCases\Authorization\Handlers;

use App\Modules\Core\Http\Requests\FormRequest;
use App\Modules\Core\UseCases\CaseHandler;

class GetUniqueCodeFromECP implements CaseHandler
{
    protected string $rawSign;

    public function __construct(string $rawSign)
    {
        $this->rawSign = $rawSign;
    }

    public function handle(): string
    {
        try {
            euspe_setcharset(65001);

            $iErrorCode = 0;
            euspe_init($iErrorCode);

            $sSign = base64_decode($this->rawSign);
            $signerInfo = null;
            $sSignerCert = null;

            euspe_getsignerinfoex(0, $sSign, $signerInfo, $sSignerCert, $iErrorCode);

            $code = $this->selectUniqueCode($signerInfo);
        } catch (\Exception | \Error $exception) {
           $this->throwException();
        }

//        \Log::info($signerInfo);
//        \Log::info($code);
//        \Log::info('----');

        return $code;
    }

    private function selectUniqueCode(array $rawSignerInfo): string
    {
        if($rawSignerInfo['subjEDRPOUCode'] !== '') {
            $code = $rawSignerInfo['subjEDRPOUCode'];
        } elseif($rawSignerInfo['subjDRFOCode'] !== '') {
            $code = $rawSignerInfo['subjDRFOCode'];
        } else {
            $this->throwException();
        }

        return $code;
    }

    private function throwException(): void
    {
        (new FormRequest)->throwValidationException(
            [
                'key' => 'Failed to identify key!',
            ],
        );
    }
}
