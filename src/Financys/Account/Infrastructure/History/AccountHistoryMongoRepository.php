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
                'account_id' => $account->id(),
                'user_id' => $account->userId(),
                'code' => $account->code(),
                'name' => $account->name(),
                'balance' => $account->balance()->amount(),
                'currency' => $account->balance()->symbol(),
                'datetime' => now()
            ]
        );
    }

    public function findHistoryByAccountId(string $accountId): array
    {
        return DB::connection('mongodb')->table('history.accounts')
            ->where('account_id', $accountId)
            ->orderByDesc('datetime')
            ->get()
            ->toArray();
    }
}