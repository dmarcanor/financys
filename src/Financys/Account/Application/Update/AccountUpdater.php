<?php

declare(strict_types=1);

namespace Financys\Account\Application\Update;

use Financys\Account\Domain\AccountCode;
use Financys\Account\Domain\AccountName;
use Financys\Account\Domain\AccountNotFound;
use Financys\Account\Domain\AccountNotOwnedByUser;
use Financys\Account\Domain\AccountRepository;
use Shared\Domain\EventBus;
use Shared\Domain\Uuid;

final class AccountUpdater
{
    public function __construct(
        private readonly AccountRepository $accountRepository,
        private readonly EventBus $eventBus
    ) {}

    public function __invoke(AccountUpdaterRequest $request): void
    {
        $account = $this->accountRepository->find($request->id);

        if ($account === null) {
            throw new AccountNotFound($request->id);
        }

        if (! $account->isOwnedBy(new Uuid($request->requestingUserId))) {
            throw new AccountNotOwnedByUser($account->id());
        }

        $account->update(
            new AccountName($request->name),
            new AccountCode($request->code)
        );

        $this->accountRepository->update($account);
        $this->eventBus->dispatch(...$account->extractEvents());
    }
}
