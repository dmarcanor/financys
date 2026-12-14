<?php

declare(strict_types=1);

namespace Financys\Account\Application\History;

use Financys\Account\Domain\Account;
use Financys\Account\Domain\AccountBalance;
use Financys\Account\Domain\AccountCode;
use Financys\Account\Domain\AccountHistoryRepository;
use Financys\Account\Domain\AccountName;
use Shared\Domain\Symbols;
use Shared\Domain\Uuid;

final class AccountHistoryCreator
{
    public function __construct(
        private AccountHistoryRepository $historyRepository,
    ) {}

    public function __invoke(AccountHistoryCreatorRequest $request): void
    {
        $account = new Account(
            new Uuid($request->accountId),
            new Uuid($request->userId),
            new AccountCode($request->code),
            new AccountName($request->name),
            new AccountBalance(Symbols::from($request->currency), $request->balance)
        );

        $this->historyRepository->save($account);
    }
}