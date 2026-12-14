<?php

declare(strict_types=1);

namespace Financys\Account\Application\List;

use Financys\Account\Domain\Account;
use Financys\Account\Domain\AccountRepository;
use Financys\Account\Infrastructure\Find\AccountFinderResponse;

final class AccountLinter
{
    public function __construct(
        private readonly AccountRepository $repository,
    ) {}

    public function __invoke(AccountLinterRequest $request): AccountLinterResponse
    {
        $accounts = $this->repository->findByUserId($request->requestingUserId);

        $accountsData = array_map(
            fn (Account $account) => [
                'id' => $account->id(),
                'userId' => $account->userId(),
                'code' => $account->code(),
                'name' => $account->name(),
                'balance' => $account->balance()->amount(),
                'currency' => $account->balance()->symbol(),
            ],
            $accounts
        );

        return new AccountLinterResponse($accountsData);
    }
}
