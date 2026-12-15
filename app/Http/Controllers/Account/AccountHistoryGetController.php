<?php

declare(strict_types=1);

namespace App\Http\Controllers\Account;

use App\Http\Controllers\ApiController;
use Financys\Account\Application\History\Find\AccountHistoryFinder;
use Financys\Account\Application\History\Find\AccountHistoryFinderRequest;
use Financys\Account\Domain\AccountNotFound;
use Financys\Account\Domain\AccountNotOwnedByUser;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * @OA\Get(
 *     path="/account/{id}/history",
 *     summary="Get account history",
 *     description="Retrieves the change history of an account owned by the authenticated user",
 *     operationId="getAccountHistory",
 *     tags={"Accounts"},
 *     security={{"bearerAuth":{}}},
 *     @OA\Parameter(
 *         name="id",
 *         in="path",
 *         required=true,
 *         description="Account UUID",
 *         @OA\Schema(type="string", format="uuid")
 *     ),
 *     @OA\Response(
 *         response=200,
 *         description="Account history retrieved successfully",
 *         @OA\JsonContent(
 *             @OA\Property(property="error", type="array", @OA\Items(type="string"), example={}),
 *             @OA\Property(property="body", type="object",
 *                 @OA\Property(property="history", type="array",
 *                     @OA\Items(
 *                         type="object",
 *                         @OA\Property(property="account_id", type="string", format="uuid"),
 *                         @OA\Property(property="user_id", type="string", format="uuid"),
 *                         @OA\Property(property="code", type="string"),
 *                         @OA\Property(property="name", type="string"),
 *                         @OA\Property(property="balance", type="number", format="float"),
 *                         @OA\Property(property="currency", type="string"),
 *                         @OA\Property(property="datetime", type="string", format="date-time")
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
 *     ),
 *     @OA\Response(
 *         response=404,
 *         description="Account not found or not owned by user",
 *         @OA\JsonContent(
 *             @OA\Property(property="error", type="array", @OA\Items(type="string"), example={"Account not found"}),
 *             @OA\Property(property="body", type="object")
 *         )
 *     )
 * )
 */
class AccountHistoryGetController extends ApiController
{
    public function __construct(
        private readonly AccountHistoryFinder $finder,
    ) {}

    public function __invoke(string $id, Request $request): JsonResponse
    {
        try {
            $userId = $request->user()->id;

            $response = ($this->finder)(new AccountHistoryFinderRequest($id, $userId));

            return $this->formatResponse([
                'history' => $response->history,
            ], [], 200);
        } catch (AccountNotFound | AccountNotOwnedByUser) {
            return $this->formatResponse(
                [],
                [sprintf('Account with ID %s not found.', $id)],
                JsonResponse::HTTP_NOT_FOUND
            );
        }
    }
}
