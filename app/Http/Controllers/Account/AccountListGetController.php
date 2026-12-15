<?php

declare(strict_types=1);

namespace App\Http\Controllers\Account;

use App\Http\Controllers\ApiController;
use Financys\Account\Application\List\AccountLinter;
use Financys\Account\Application\List\AccountLinterRequest;
use Illuminate\Http\Request;

/**
 * @OA\Get(
 *     path="/account",
 *     summary="List all accounts",
 *     description="Retrieves all accounts owned by the authenticated user",
 *     operationId="listAccounts",
 *     tags={"Accounts"},
 *     security={{"bearerAuth":{}}},
 *     @OA\Response(
 *         response=200,
 *         description="Accounts retrieved successfully",
 *         @OA\JsonContent(
 *             @OA\Property(property="error", type="array", @OA\Items(type="string"), example={}),
 *             @OA\Property(property="body", type="object",
 *                 @OA\Property(property="accounts", type="array",
 *                     @OA\Items(
 *                         type="object",
 *                         @OA\Property(property="id", type="string", format="uuid"),
 *                         @OA\Property(property="userId", type="string", format="uuid"),
 *                         @OA\Property(property="code", type="string"),
 *                         @OA\Property(property="name", type="string"),
 *                         @OA\Property(property="balance", type="number", format="float"),
 *                         @OA\Property(property="currency", type="string")
 *                     )
 *                 )
 *             )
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
final class AccountListGetController extends ApiController
{
    public function __construct(
        private readonly AccountLinter $linter,
    ) {}

    public function __invoke(Request $request): \Illuminate\Http\JsonResponse
    {
        $response = ($this->linter)(
            new AccountLinterRequest($request->user()->id)
        );

        return $this->formatResponse(
            ['accounts' => $response->accounts],
            [],
            200
        );
    }
}
