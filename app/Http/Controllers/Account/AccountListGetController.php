<?php

declare(strict_types=1);

namespace App\Http\Controllers\Account;

use App\Http\Controllers\ApiController;
use Financys\Account\Application\List\AccountLinter;
use Financys\Account\Application\List\AccountLinterRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use OpenApi\Attributes as OA;

#[OA\Get(
    path: "/account",
    summary: "List all accounts",
    description: "Retrieves all accounts owned by the authenticated user",
    operationId: "listAccounts",
    tags: ["Accounts"],
    security: [["bearerAuth" => []]],
    parameters: [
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
            description: "Accounts retrieved successfully",
            content: new OA\JsonContent(
                properties: [
                    new OA\Property(property: "error", type: "array", items: new OA\Items(type: "string"), example: []),
                    new OA\Property(property: "body", type: "object",
                        properties: [
                            new OA\Property(property: "accounts", type: "array",
                                items: new OA\Items(
                                    properties: [
                                        new OA\Property(property: "id", type: "string", format: "uuid"),
                                        new OA\Property(property: "userId", type: "string", format: "uuid"),
                                        new OA\Property(property: "code", type: "string", example: "ACC001"),
                                        new OA\Property(property: "name", type: "string", example: "My Savings Account"),
                                        new OA\Property(property: "balance", type: "number", format: "float", example: 1000.50),
                                        new OA\Property(property: "currency", type: "string", example: "USD"),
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
    ]
)]
class AccountListGetController extends ApiController
{
    public function __construct(
        private readonly AccountLinter $linter,
    ) {}

    public function __invoke(Request $request): JsonResponse
    {
        $response = ($this->linter)(new AccountLinterRequest($request->user()->id));

        return $this->formatResponse(
            ['accounts' => $response->accounts],
            [],
            200
        );
    }
}
