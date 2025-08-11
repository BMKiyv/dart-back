<?php

namespace App\Modules\Authorization\UseCases\Authorization\Handlers;

use App\Modules\Authorization\DTO\SignIn\ResponseFromSignInHandlerDTO;
use App\Modules\Authorization\Models\UserAuthorizationByECP;
use App\Modules\Authorization\Models\User;
use App\Modules\Core\UseCases\CaseHandler;
use App\Modules\Core\UseCases\Trembita\Nais\Edr\EDRService;
use App\Modules\Core\UseCases\Trembita\Nais\Edr\Objects\SubjectObject;
use App\Modules\Hotel\Models\Hotel;
use App\Modules\TourOperator\Models\TourOperator;
use Tymon\JWTAuth\Facades\JWTAuth;

final class SignInThroughECP implements CaseHandler
{
    protected string $rawSign;

    public function __construct(string $rawSign)
    {
        $this->rawSign = $rawSign;
    }

    public function handle(): ResponseFromSignInHandlerDTO
    {
        $token = null;
        if($user = $this->getUser()) {
            $token = JWTAuth::fromUser($user);

            if(! $token) {
                $user = null;
            }
        }
        $success = isset($user);

        return ResponseFromSignInHandlerDTO::fromArray(compact('success', 'token', 'user'));
    }

    private function getUser(): ?User
    {
        $userAuthorizationByECP = $this->getUserAuthorizationByECP();

        if($userAuthorizationByECP) {
            $user = $userAuthorizationByECP->user()
                ->where([
                    'is_active' => true,
                    'is_activate_authorization_by_ecp' => true,
                ])
                ->first();
        } else {
            $user = null;
        }

        return $user;
    }

    private function getUserAuthorizationByECP(): ?UserAuthorizationByECP
    {
        $theUniqueCode = (new GetUniqueCodeFromECP($this->rawSign))->handle();
        $userAuthorizationByECP = UserAuthorizationByECP::where('key', $theUniqueCode)->first();
        if (is_null($userAuthorizationByECP)) {
            try {
                $subjectObject = (new EDRService)->getSubject($theUniqueCode);

                //todo: remove this after testing
                $isTourOperatorSystemAdminTourOperator = $theUniqueCode == env('TREMBITA_SYSTEM_ADMIN_CODE_TOUR_OPERATOR');
                $isTourOperatorSystemAdminHotel = $theUniqueCode == env('TREMBITA_SYSTEM_ADMIN_CODE_HOTEL');

                if ($subjectObject->isTourOperator() || $isTourOperatorSystemAdminTourOperator) {
                    $userAuthorizationByECP = $this->tourOperatorAuthorizationByECP($theUniqueCode, $subjectObject);
                } elseif ($subjectObject->isHotel() || $isTourOperatorSystemAdminHotel) {
                    $userAuthorizationByECP = $this->hotelAuthorizationByECP($theUniqueCode, $subjectObject);
                }
            } catch (\Throwable $th) {
                return null;
            }
        }

        return $userAuthorizationByECP;
    }

    protected function tourOperatorAuthorizationByECP(string $theUniqueCode, SubjectObject $subjectObject): UserAuthorizationByECP
    {
        $tourOperator = TourOperator::where('code_rnokpp', $theUniqueCode)->orWhere('code_main', $theUniqueCode)->first();
        if (!$tourOperator) {
            $userAuthorizationByECP = (new SignUpTourOperatorUsingEdr($theUniqueCode, $subjectObject))->handle();
        } else {
            $userAuthorizationByECP = (new SetECPKeyForSignInDuringSignUp($tourOperator->uuid, $theUniqueCode))->handle();
        }

        return $userAuthorizationByECP;
    }

    protected function hotelAuthorizationByECP(string $theUniqueCode, SubjectObject $subjectObject): UserAuthorizationByECP
    {
        $hotel = Hotel::where('code_rnokpp', $theUniqueCode)->orWhere('code_main', $theUniqueCode)->first();
        if (!$hotel) {
            $userAuthorizationByECP = (new SignUpHotelUsingEdr($theUniqueCode, $subjectObject))->handle();
        } else {
            $userAuthorizationByECP = (new SetECPKeyForSignInDuringSignUp($hotel->uuid, $theUniqueCode))->handle();
        }

        return $userAuthorizationByECP;
    }

}
