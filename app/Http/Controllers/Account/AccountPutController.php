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
use OpenApi\Attributes as OA;

#[OA\Put(
    path: "/account/{id}",
    summary: "Update account",
    description: "Updates an existing account owned by the authenticated user",
    operationId: "updateAccount",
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
    requestBody: new OA\RequestBody(
        required: true,
        content: new OA\JsonContent(
            required: ["code", "name"],
            properties: [
                new OA\Property(property: "code", type: "string", example: "ACC002"),
                new OA\Property(property: "name", type: "string", example: "Updated Account Name"),
            ]
        )
    ),
    responses: [
        new OA\Response(
            response: 200,
            description: "Account updated successfully",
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
class AccountPutController extends ApiController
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
