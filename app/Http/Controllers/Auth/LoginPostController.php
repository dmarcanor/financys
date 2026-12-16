<?php

declare(strict_types=1);

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\ApiController;
use Financys\Auth\Application\Authenticate\Authenticator;
use Financys\Auth\Application\Authenticate\AuthenticatorRequest;
use Financys\Auth\Domain\FailedAuthenticationException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use OpenApi\Attributes as OA;

#[OA\Post(
    path: "/login",
    summary: "Authenticate user and get JWT token",
    description: "Authenticates a user with email and password, returns JWT token",
    operationId: "login",
    tags: ["Authentication"],
    requestBody: new OA\RequestBody(
        required: true,
        content: new OA\JsonContent(
            required: ["email", "password"],
            properties: [
                new OA\Property(property: "email", type: "string", format: "email", example: "user@example.com"),
                new OA\Property(property: "password", type: "string", format: "password", example: "secret123"),
            ]
        )
    ),
    responses: [
        new OA\Response(
            response: 200,
            description: "Successful authentication",
            content: new OA\JsonContent(
                properties: [
                    new OA\Property(property: "error", type: "array", items: new OA\Items(type: "string"), example: []),
                    new OA\Property(property: "body", type: "object",
                        properties: [
                            new OA\Property(property: "access_token", type: "string", example: "eyJ0eXAiOiJKV1QiLCJhbGci..."),
                            new OA\Property(property: "token_type", type: "string", example: "bearer"),
                            new OA\Property(property: "expires_at", type: "string", format: "date-time", example: "2024-01-15T11:30:00Z"),
                        ]
                    ),
                ]
            )
        ),
        new OA\Response(
            response: 400,
            description: "Validation error",
            content: new OA\JsonContent(
                properties: [
                    new OA\Property(property: "error", type: "array", items: new OA\Items(type: "string")),
                    new OA\Property(property: "body", type: "object"),
                ]
            )
        ),
        new OA\Response(
            response: 401,
            description: "Authentication failed",
            content: new OA\JsonContent(
                properties: [
                    new OA\Property(property: "error", type: "array", items: new OA\Items(type: "string"), example: ["Invalid credentials"]),
                    new OA\Property(property: "body", type: "object"),
                ]
            )
        ),
    ]
)]
class LoginPostController extends ApiController
{
    public function __construct(private Authenticator $authenticator) {}

    public function __invoke(Request $request): JsonResponse
    {
        return $this->validate(function () use ($request) {
            $credentials = $request->validate([
                'email' => 'required|email',
                'password' => 'required',
            ]);

            try {
                $response = ($this->authenticator)(new AuthenticatorRequest(
                    $credentials['email'],
                    $credentials['password']
                ));

                return $this->formatResponse(
                    [
                        'access_token' => $response->token,
                        'token_type' => $response->type,
                        'expires_at' => $response->expiresAt,
                    ],
                    [],
                    JsonResponse::HTTP_OK
                );
            } catch (FailedAuthenticationException $e) {
                return $this->formatResponse(
                    [],
                    [$e->getMessage()],
                    JsonResponse::HTTP_UNAUTHORIZED
                );
            }
        });
    }
}
