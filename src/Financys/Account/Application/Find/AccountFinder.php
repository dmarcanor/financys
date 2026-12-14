<?php

declare(strict_types=1);

namespace Financys\Account\Application\Find;

use Financys\Account\Domain\AccountNotFound;
use Financys\Account\Domain\AccountNotOwnedByUser;
use Financys\Account\Domain\AccountRepository;
use Shared\Domain\Uuid;

final class AccountFinder
{
    public function __construct(
        private readonly AccountRepository $repository
    ) {}

    public function __invoke(AccountFinderRequest $request): AccountFinderResponse
    {
        $account = $this->repository->find($request->id);

        if ($account === null) {
            throw new AccountNotFound($request->id);
        }

        if (! $account->isOwnedBy(new Uuid($request->requestingUserId))) {
            throw new AccountNotOwnedByUser($request->id);
        }

        return new AccountFinderResponse(
            $account->id(),
            $account->userId(),
            $account->code(),
            $account->name(),
            $account->balance()->amount(),
            $account->balance()->symbol()
        );
    }
}
