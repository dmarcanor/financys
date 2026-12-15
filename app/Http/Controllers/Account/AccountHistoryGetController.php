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
