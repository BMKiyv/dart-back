<?php

namespace App\Modules\AccessAdministrator\Http\Controllers\Dart;

use Illuminate\Http\JsonResponse;
use App\Modules\Core\Http\Controllers\BaseController;
use App\Modules\AccessAdministrator\DTO\Users\Dart\CreateDartDTO;
use App\Modules\AccessAdministrator\DTO\Users\Dart\UpdateDartDTO;
use App\Modules\AccessAdministrator\Http\Requests\Dart\CreateDartRequest;
use App\Modules\AccessAdministrator\Http\Requests\Dart\UpdateDartRequest;
use App\Modules\AccessAdministrator\UseCases\Dart\ActionsWithDart\DartService;

final class DartController extends BaseController
{
    protected DartService $service;

    public function __construct()
    {
        $this->service = new DartService;

        $this->middleware('logging');
    }

    public function create(CreateDartRequest $request): JsonResponse
    {
        $user = $this->service->create(CreateDartDTO::fromArray($request->validated()));

        $this->actionForLogging = 'created_new_user_the_dart';
        return $this->response('User created!', compact('user'));
    }

    public function update(UpdateDartRequest $request): JsonResponse
    {
        $user = $this->service->update(UpdateDartDTO::fromArray($request->validated()));

        $this->actionForLogging = 'updated_user_the_dart';
        return $this->response('User updated!', compact('user'));
    }
}
