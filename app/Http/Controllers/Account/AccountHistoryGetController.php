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
use OpenApi\Attributes as OA;

#[OA\Get(
    path: "/account/{id}/history",
    summary: "Get account history",
    description: "Retrieves the complete history of changes for an account owned by the authenticated user",
    operationId: "getAccountHistory",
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
            description: "Account history retrieved successfully",
            content: new OA\JsonContent(
                properties: [
                    new OA\Property(property: "error", type: "array", items: new OA\Items(type: "string"), example: []),
                    new OA\Property(property: "body", type: "object",
                        properties: [
                            new OA\Property(property: "history", type: "array",
                                items: new OA\Items(
                                    properties: [
                                        new OA\Property(property: "account_id", type: "string", format: "uuid"),
                                        new OA\Property(property: "user_id", type: "string", format: "uuid"),
                                        new OA\Property(property: "code", type: "string", example: "ACC001"),
                                        new OA\Property(property: "name", type: "string", example: "My Savings Account"),
                                        new OA\Property(property: "balance", type: "number", format: "float", example: 1000.50),
                                        new OA\Property(property: "currency", type: "string", example: "USD"),
                                        new OA\Property(property: "datetime", type: "string", format: "date-time", example: "2024-01-15T10:30:00Z"),
                                    ]
                                )
                            ),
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
