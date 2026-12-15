<?php

declare(strict_types=1);

namespace App\Http\Controllers\Account;

use App\Http\Controllers\ApiController;
use Financys\Account\Application\Update\AccountUpdater;
use Financys\Account\Application\Update\AccountUpdaterRequest;
use Financys\Account\Domain\AccountNotFound;
use Financys\Account\Domain\AccountNotOwnedByUser;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * @OA\Put(
 *     path="/account/{id}",
 *     summary="Update account details",
 *     description="Updates the details of an existing account owned by the authenticated user",
 *     operationId="updateAccount",
 *     tags={"Accounts"},
 *     security={{"bearerAuth":{}}},
 *     @OA\Parameter(
 *         name="id",
 *         in="path",
 *         required=true,
 *         description="Account UUID",
 *         @OA\Schema(type="string", format="uuid")
 *     ),
 *     @OA\RequestBody(
 *         required=true,
 *         @OA\JsonContent(
 *             required={"code","name"},
 *             @OA\Property(property="code", type="string", example="ACC001"),
 *             @OA\Property(property="name", type="string", example="Updated Account Name")
 *         )
 *     ),
 *     @OA\Response(
 *         response=200,
 *         description="Account updated successfully",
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
final class AccountPutController extends ApiController
{
    public function __construct(
        public AccountUpdater $updater,
    ) {}

    public function __invoke(string $id, Request $request): JsonResponse
    {
        return $this->validate(function () use ($id, $request) {
            $fields = $request->validate([
                'code' => 'string|required',
                'name' => 'string|required',
            ]);

            try {
                ($this->updater)(new AccountUpdaterRequest(
                    $id,
                    $fields['code'],
                    $fields['name'],
                    $request->user()->id,
                ));

                return $this->formatResponse(
                    [],
                    [],
                    JsonResponse::HTTP_OK
                );
            } catch (AccountNotFound|AccountNotOwnedByUser) {
                return $this->formatResponse(
                    [],
                    [sprintf('Account with ID %s not found.', $id)],
                    JsonResponse::HTTP_NOT_FOUND
                );
            }
        });
    }
}
