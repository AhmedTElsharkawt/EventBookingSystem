<?php

namespace App\Http\Controllers\Api;

use App\{Http\Controllers\Controller,
    Http\Requests\Api\LoginRequest,
    Http\Requests\Api\RegisterRequest,
    Http\Resources\UserResource,
    Models\User,
    Services\UserService,
    Utils\HttpFoundation\HttpStatus,
    Utils\HttpFoundation\Response};
use Illuminate\{Http\Request,
    Support\Facades\Auth};

class AuthController extends Controller
{
    public function __construct(private readonly UserService $service)
    {
    }

    public function login(LoginRequest $request): Response
    {
        if (!Auth::attempt($request->only('email', 'password'))) {
            return Response::error(
                message: __('auth.failed'),
                status: HttpStatus::HTTP_UNAUTHORIZED
            );
        }

        $user = Auth::user();

        return Response::response(
            message: __('share.logged_successfully'),
            data: [
                'token' => $this->service->revokeAndCreateToken(user: $user),
                'user' => new UserResource(resource: $user),
            ]
        );
    }

    public function register(RegisterRequest $request): Response
    {
        $user = $this->service->create(data: $request->validated());
        return Response::response(
            message: __(key:'share.registered_successfully'),
            data: [
                'token' => $this->service->revokeAndCreateToken(user: $user),
                'user' => new UserResource(resource: $user)
            ]
        );
    }

    public function me(): Response
    {
        return Response::response(
            message: __(key:'share.request_successfully'),
            data: [
                'user' => new UserResource(resource: auth()->user()),
            ]
        );
    }

    public function logout(): Response
    {
        $this->service->revokeTokens(user: auth()->user());
        return Response::response(
            message: __(key:'share.logout_successfully'),
        );
    }
}
