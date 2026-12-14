<?php

declare(strict_types=1);

namespace Financys\Account\Application\History\Find;

use Financys\Account\Domain\AccountHistoryRepository;
use Financys\Account\Domain\AccountNotFound;
use Financys\Account\Domain\AccountNotOwnedByUser;
use Financys\Account\Domain\AccountRepository;
use Shared\Domain\Uuid;

final readonly class AccountHistoryFinder
{
    public function __construct(
        private AccountRepository $repository,
        private AccountHistoryRepository $historyRepository,
    ) {}

    public function __invoke(AccountHistoryFinderRequest $request): AccountHistoryFinderResponse
    {
        $account = $this->repository->find($request->accountId);

        if ($account === null) {
            throw new AccountNotFound($request->accountId);
        }

        if (!$account->isOwnedBy(new Uuid($request->userId))) {
            throw new AccountNotOwnedByUser($request->accountId);
        }

        $history = $this->historyRepository->findHistoryByAccountId($request->accountId);

        return new AccountHistoryFinderResponse($history);
    }
}
