<?php

declare(strict_types=1);

namespace App\Http\Controllers\Account;

use App\Http\Controllers\ApiPostController;
use Financys\Account\Application\Create\AccountCreator;
use Financys\Account\Application\Create\AccountCreatorRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use OpenApi\Attributes as OA;

#[OA\Post(
    path: "/account",
    summary: "Create a new account",
    description: "Creates a new financial account for the authenticated user",
    operationId: "createAccount",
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
        new OA\Parameter(
            name: "Idempotency-Key",
            in: "header",
            required: true,
            description: "UUID to ensure request idempotency",
            schema: new OA\Schema(type: "string", format: "uuid", example: "550e8400-e29b-41d4-a716-446655440000")
        ),
    ],
    requestBody: new OA\RequestBody(
        required: true,
        content: new OA\JsonContent(
            required: ["id", "code", "name", "currency"],
            properties: [
                new OA\Property(property: "id", type: "string", format: "uuid", example: "550e8400-e29b-41d4-a716-446655440000"),
                new OA\Property(property: "code", type: "string", example: "ACC001"),
                new OA\Property(property: "name", type: "string", example: "My Savings Account"),
                new OA\Property(property: "currency", type: "string", example: "USD"),
            ]
        )
    ),
    responses: [
        new OA\Response(
            response: 200,
            description: "Account created successfully",
            content: new OA\JsonContent(
                properties: [
                    new OA\Property(property: "error", type: "array", items: new OA\Items(type: "string"), example: []),
                    new OA\Property(property: "body", type: "object", example: []),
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
