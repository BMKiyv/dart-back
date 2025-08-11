<?php

namespace App\Modules\Authorization\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Auth\AuthenticationException;
use App\Modules\Core\Http\Controllers\BaseController;
use App\Modules\Authorization\Http\Requests\SignInThroughECPRequest;
use App\Modules\Authorization\Http\Requests\ResetUserPasswordRequest;
use App\Modules\Authorization\Http\Requests\SetECPKeyForSignInRequest;
use App\Modules\Authorization\DTO\SignIn\ResponseFromSignInHandlerDTO;
use App\Modules\Authorization\UseCases\Authorization\AuthorizationService;
use App\Modules\Authorization\Http\Requests\ResetUserPasswordConfirmRequest;
use App\Modules\Authorization\Http\Requests\SignInThroughBasicCredentialsRequest;

final class AuthUserController extends BaseController
{
    protected AuthorizationService $service;

    public function __construct()
    {
        $this->service = new AuthorizationService;

        $this->middleware("auth", ['only' => ['me', 'logout', 'refresh', 'setECPKeyForSignIn']]);
    }

    /**
     * Get a JWT via given credentials.
     *
     * @param  SignInThroughBasicCredentialsRequest  $request
     *
     * @return JsonResponse
     */
    public function signInThroughBasicCredentials(SignInThroughBasicCredentialsRequest $request): JsonResponse
    {
        $credentials = $request->validated();

        /* @var ResponseFromSignInHandlerDTO */
        $responseFromLoginHandler = $this->service->signInThroughBasicCredentials($credentials['email'], $credentials['password']);

        if ($responseFromLoginHandler->isSuccess()) {
            $response = $this->respondWithToken($responseFromLoginHandler->getToken());
            $response['user'] = $responseFromLoginHandler->getUser();
            $response['redirect'] = $request->get('redirect');

            $this->actionForLogging = 'successful_authorization_through_basic_credentials';
            return $this->response(__('auth.success'), $response);
        }

        return $this->response(__('auth.failed'), [], ['status' => 'Wrong credentials'], 401);
    }

    public function signInThroughECP(SignInThroughECPRequest $request): JsonResponse
    {
        /* @var ResponseFromSignInHandlerDTO */
        $responseFromLoginHandler = $this->service->signInThroughECP($request->input('raw_sign'));

        if ($responseFromLoginHandler->isSuccess()) {
            $response = $this->respondWithToken($responseFromLoginHandler->getToken());
            $response['user'] = $responseFromLoginHandler->getUser();
            $response['redirect'] = $request->get('redirect');

            $this->actionForLogging = 'successful_authorization_through_ecp';
            return $this->response(__('auth.success'), $response);
        }

        return $this->response(__('auth.failed'), [], ['status' => 'Wrong credentials'], 401);
    }

    public function setECPKeyForSignIn(SetECPKeyForSignInRequest $request): JsonResponse
    {
        $this->actionForLogging = 'registered_ecp_key_for_authorization';

        $this->service->setECPKeyForSignIn($request->input('raw_sign'));

        return $this->response();
    }

    public function deleteECPKey(): JsonResponse
    {
        $this->service->deleteUniqueCodeFromECP();

        $this->actionForLogging = 'deleted_ecp_key_for_authorization';

        return $this->response('ECP key deleted!');
    }

    /**
     * @param  ResetUserPasswordRequest  $request
     *
     * @return JsonResponse
     */
    public function resetPassword(ResetUserPasswordRequest $request): JsonResponse
    {
        $token = $this->service->resetPassword($request->input('email'));

        $data = [];
        if (config('app.development')) {
            $data['token'] = $token;
        }

        return $this->response('New reset password token successfully sent', $data);
    }

    /**
     * @param ResetUserPasswordConfirmRequest $request
     *
     * @return JsonResponse
     */
    public function resetPasswordConfirm(ResetUserPasswordConfirmRequest $request): JsonResponse
    {
        $this->service->resetPasswordConfirm($request->input('token'), $request->input('password'));

        return $this->response('New password successfully create');
    }

    /**
     * @return JsonResponse
     *
     * Get the authenticated User.
     *
     * @throws AuthenticationException
     */
    public function me(): JsonResponse
    {
        return $this->response('My data', [
            'user' => $this->service->getAuthorizationUser()
        ]);
    }

    /**
     * Log the user out (Invalidate the token).
     *
     * @return JsonResponse
     */
    public function logout(): JsonResponse
    {
       $this->service->logout();

        return $this->response('Successfully logged out');
    }

    /**
     * Refresh a token.
     *
     * @return JsonResponse
     */
    public function refresh(): JsonResponse
    {
        return $this->response(
            'Access token updated successfully',
            $this->respondWithToken($this->service->refreshToken())
        );
    }

    /**
     * Get the token array structure.
     *
     * @param  string $token
     *
     * @return array
     */
    protected function respondWithToken(string $token): array
    {
        return [
            'access_token' => $token,
            'token_type' => 'bearer'
        ];
    }
}
