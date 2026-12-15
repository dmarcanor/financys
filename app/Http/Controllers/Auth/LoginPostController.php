<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\ApiController;
use Financys\Auth\Application\Authenticate\Authenticator;
use Financys\Auth\Application\Authenticate\AuthenticatorRequest;
use Financys\Auth\Domain\FailedAuthenticationException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * @OA\Post(
 *     path="/login",
 *     summary="Authenticate user and get JWT token",
 *     description="Authenticates a user with email and password, returns JWT token",
 *     operationId="login",
 *     tags={"Authentication"},
 *     @OA\RequestBody(
 *         required=true,
 *         @OA\JsonContent(
 *             required={"email","password"},
 *             @OA\Property(property="email", type="string", format="email", example="user@example.com"),
 *             @OA\Property(property="password", type="string", format="password", example="secret123")
 *         )
 *     ),
 *     @OA\Response(
 *         response=200,
 *         description="Successful authentication",
 *         @OA\JsonContent(
 *             @OA\Property(property="error", type="array", @OA\Items(type="string"), example={}),
 *             @OA\Property(property="body", type="object",
 *                 @OA\Property(property="access_token", type="string", example="eyJ0eXAiOiJKV1QiLCJhbGci..."),
 *                 @OA\Property(property="token_type", type="string", example="bearer"),
 *                 @OA\Property(property="expires_at", type="integer", example=1234567890)
 *             )
 *         )
 *     ),
 *     @OA\Response(
 *         response=400,
 *         description="Validation error",
 *         @OA\JsonContent(
 *             @OA\Property(property="error", type="array", @OA\Items(type="string")),
 *             @OA\Property(property="body", type="object")
 *         )
 *     ),
 *     @OA\Response(
 *         response=401,
 *         description="Authentication failed",
 *         @OA\JsonContent(
 *             @OA\Property(property="error", type="array", @OA\Items(type="string"), example={"Invalid credentials"}),
 *             @OA\Property(property="body", type="object")
 *         )
 *     )
 * )
 */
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
