<?php

namespace App\Modules\Core\LoggerOfRequest;

use App\Modules\Authorization\Models\User;
use App\Modules\Core\UseCases\CaseHandler;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Date;

final class LogDTOFactory implements CaseHandler
{
    private Request $request;
    private JsonResponse $response;

    public function __construct(Request $request, JsonResponse $response)
    {
        $this->request = $request;
        $this->response = $response;
    }

    public function handle(): LogDTO
    {
        /** @var User $user */
        $user = $this->request->user();
        if(is_null($user) or $this->response->getStatusCode() !== 200) {
            exit();
        }

        $action = $this->translateAction($this->response->headers->get('Action-Log'));
        $requestIP = $this->request->getClientIp();
        $requestURI = $this->request->getUri();
        $requestParams = $this->prepareRequestParams();
        $responseBody = $this->prepareResponseBody();
        $responseStatus = $this->response->getStatusCode();
        $userUUID = $user->role_uuid;

        $dateTime = Date::now();

        return LogDTO::fromArray(compact('action', 'requestIP', 'requestURI', 'requestParams', 'responseBody','responseBody', 'responseStatus', 'userUUID', 'dateTime'));
    }

    private function translateAction(string $action): string
    {
        return  __("user_action.$action");
    }

    private function prepareRequestParams(): array
    {
        $requestParams = $this->request->input();

        $keysForHiding = ['password'];
        foreach ($keysForHiding as $keyForHiding) {
            if(isset($requestParams[$keyForHiding])) {
                $requestParams[$keyForHiding] = '****';
            }
        }

        return $requestParams;
    }

    private function prepareResponseBody(): string
    {
        $responseBody = $this->response->getContent();
        $keysForHiding = ['access_token'];
        foreach ($keysForHiding as $keyForHiding) {
            $responseBody = preg_replace('/"' . $keyForHiding . '":".*?"/', '"' . $keyForHiding . '":"****"', $responseBody);
        }

        return $responseBody;
    }
}
