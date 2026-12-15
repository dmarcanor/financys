<?php

declare(strict_types=1);

namespace App\Http\Controllers\Account;

use App\Http\Controllers\ApiPostController;
use Financys\Account\Application\Create\AccountCreator;
use Financys\Account\Application\Create\AccountCreatorRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * @OA\Post(
 *     path="/account",
 *     summary="Create a new account",
 *     description="Creates a new financial account for the authenticated user",
 *     operationId="createAccount",
 *     tags={"Accounts"},
 *     security={{"bearerAuth":{}}},
 *     @OA\RequestBody(
 *         required=true,
 *         @OA\JsonContent(
 *             required={"id","code","name","currency"},
 *             @OA\Property(property="id", type="string", format="uuid", example="550e8400-e29b-41d4-a716-446655440000"),
 *             @OA\Property(property="code", type="string", example="ACC001"),
 *             @OA\Property(property="name", type="string", example="My Savings Account"),
 *             @OA\Property(property="currency", type="string", example="USD")
 *         )
 *     ),
 *     @OA\Response(
 *         response=200,
 *         description="Account created successfully",
 *         @OA\JsonContent(
 *             @OA\Property(property="error", type="array", @OA\Items(type="string"), example={}),
 *             @OA\Property(property="body", type="object", example={})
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
 *         description="Unauthenticated",
 *         @OA\JsonContent(
 *             @OA\Property(property="error", type="array", @OA\Items(type="string"), example={"Unauthenticated"}),
 *             @OA\Property(property="body", type="object")
 *         )
 *     )
 * )
 */
class AccountPostController extends ApiPostController
{
    public function __construct(
        private readonly AccountCreator $accountCreator,
    ) {}

    public function __invoke(Request $request): JsonResponse
    {
        return $this->idempotent($request, function () use ($request) {
            return $this->validate(function () use ($request) {
                $account = $request->validate([
                    'id' => 'required|unique:accounts,id',
                    'code' => 'required',
                    'name' => 'required',
                    'currency' => 'required',
                ]);

                ($this->accountCreator)(new AccountCreatorRequest(
                    $account['id'],
                    auth()->user()->id,
                    $account['code'],
                    $account['name'],
                    $account['currency'],
                ));

                return $this->formatResponse(
                    [],
                    [],
                    JsonResponse::HTTP_OK
                );
            });
        });
    }
}
