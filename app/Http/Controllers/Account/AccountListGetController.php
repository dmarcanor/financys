<?php

declare(strict_types=1);

namespace App\Http\Controllers\Account;

use App\Http\Controllers\ApiController;
use Financys\Account\Application\List\AccountLinter;
use Financys\Account\Application\List\AccountLinterRequest;
use Illuminate\Http\Request;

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
