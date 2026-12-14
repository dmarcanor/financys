<?php

declare(strict_types= 1);

namespace Financys\Account\Infrastructure\History;

use Financys\Account\Domain\Account;
use Financys\Account\Domain\AccountHistoryRepository;
use Illuminate\Support\Facades\DB;

final class AccountHistoryMongoRepository implements AccountHistoryRepository
{
    public function save(Account $account): void
    {
        DB::connection('mongodb')->table('history.accounts')->insert(
            [
                ...$account->toArray(),
                'datetime' => now()
            ]
        );
    }
}