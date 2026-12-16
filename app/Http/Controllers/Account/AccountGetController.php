<?php

declare(strict_types=1);

namespace App\Http\Controllers\Account;

use App\Http\Controllers\ApiController;
use Financys\Account\Application\Find\AccountFinder;
use Financys\Account\Application\Find\AccountFinderRequest;
use Financys\Account\Domain\AccountNotFound;
use Financys\Account\Domain\AccountNotOwnedByUser;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use OpenApi\Attributes as OA;

#[OA\Get(
    path: "/account/{id}",
    summary: "Get account details",
    description: "Retrieves details of a specific account owned by the authenticated user",
    operationId: "getAccount",
    tags: ["Accounts"],
    security: [["bearerAuth" => []]],
    parameters: [
        new OA\Parameter(
            name: "id",
            in: "path",
            required: true,
            description: "Account UUID",
            schema: new OA\Schema(type: "string", format: "uuid")
        ),
        new OA\Parameter(
            name: "Authorization",
            in: "header",
            required: true,
            description: "Bearer token",
            schema: new OA\Schema(type: "string")
        ),
    ],
    responses: [
        new OA\Response(
            response: 200,
            description: "Account details retrieved successfully",
            content: new OA\JsonContent(
                properties: [
                    new OA\Property(property: "error", type: "array", items: new OA\Items(type: "string"), example: []),
                    new OA\Property(property: "body", type: "object",
                        properties: [
                            new OA\Property(property: "id", type: "string", format: "uuid", example: "550e8400-e29b-41d4-a716-446655440000"),
                            new OA\Property(property: "userId", type: "string", format: "uuid"),
                            new OA\Property(property: "code", type: "string", example: "ACC001"),
                            new OA\Property(property: "name", type: "string", example: "My Savings Account"),
                            new OA\Property(property: "balance", type: "number", format: "float", example: 1000.50),
                            new OA\Property(property: "currency", type: "string", example: "USD"),
                        ]
                    ),
                ]
            )
        ),
        new OA\Response(
            response: 401,
            description: "Unauthenticated",
            content: new OA\JsonContent(
                properties: [
                    new OA\Property(property: "error", type: "array", items: new OA\Items(type: "string"), example: ["Unauthenticated"]),
                    new OA\Property(property: "body", type: "object"),
                ]
            )
        ),
        new OA\Response(
            response: 404,
            description: "Account not found or not owned by user",
            content: new OA\JsonContent(
                properties: [
                    new OA\Property(property: "error", type: "array", items: new OA\Items(type: "string"), example: ["Account not found"]),
                    new OA\Property(property: "body", type: "object"),
                ]
            )
        ),
    ]
)]
class AccountGetController extends ApiController
{
    public function __construct(
        private readonly AccountFinder $accountFinder,
    ) {}

    public function __invoke(Request $request, string $id): JsonResponse
    {
        try {
            $account = ($this->accountFinder)(new AccountFinderRequest($id, $request->user()->id));

            return $this->formatResponse(
                [
                    'id' => $account->id,
                    'userId' => $account->userId,
                    'code' => $account->code,
                    'name' => $account->name,
                    'balance' => $account->balance,
                    'currency' => $account->currency,
                ],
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
    }
}
