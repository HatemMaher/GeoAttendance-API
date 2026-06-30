<?php

namespace Modules\Auth\Presentation\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Modules\Auth\Application\Actions\LoginAction;
use Modules\Auth\Application\Actions\LogoutAction;
use Modules\Auth\Application\DTOs\LoginData;
use Modules\Auth\Presentation\Requests\LoginRequest;

class AuthController extends Controller
{
    public function login(
        LoginRequest $request,
        LoginAction $action,
    ): JsonResponse {

        $result = $action->execute(
            LoginData::fromArray($request->validated())
        );

        return response()->json([
            'message' => 'Login successful.',
            'data' => $result,
        ]);
    }

    public function logout(
        LogoutAction $action,
    ): JsonResponse {

        $action->execute(auth()->user());

        return response()->json([
            'message' => 'Logout successful.',
        ]);
    }

    public function me(): JsonResponse
    {
        return response()->json([
            'data' => auth()->user(),
        ]);
    }
}
