<?php

declare(strict_types=1);

namespace Financys\Account\Infrastructure\Persistence;

use Financys\Account\Domain\Account;
use Financys\Account\Domain\AccountBalance;
use Financys\Account\Domain\AccountCode;
use Financys\Account\Domain\AccountName;
use Financys\Account\Domain\AccountRepository;
use Illuminate\Support\Facades\DB;
use Shared\Domain\Symbols;
use Shared\Domain\Uuid;

class AccountPostgreRepository implements AccountRepository
{
    public function create(Account $account): void
    {
        DB::table('accounts')->insert($account->toArray());
    }

    public function find(string $id): ?Account
    {
        $account = DB::table('accounts')
            ->find($id);

        if ($account === null) {
            return null;
        }

        return new Account(
            new Uuid($account->id),
            new Uuid($account->user_id),
            new AccountCode($account->code),
            new AccountName($account->name),
            new AccountBalance(
                Symbols::from($account->currency),
                (string) $account->balance,
            )
        );
    }

    public function findByUserId(string $userId): array
    {
        $accounts = DB::table('accounts')
            ->where('user_id', $userId)
            ->orderByDesc('created_at')
            ->get();

        return $accounts->map(function ($account) {
            return new Account(
                new Uuid($account->id),
                new Uuid($account->user_id),
                new AccountCode($account->code),
                new AccountName($account->name),
                new AccountBalance(
                    Symbols::from($account->currency),
                    (string) $account->balance,
                )
            );
        })->toArray();
    }

    public function update(Account $account): void
    {
        $accountModel = DB::table('accounts')
            ->where('id', $account->id());

        if ($accountModel->count() <= 0) {
            return;
        }

        $accountModel->update([
            'name' => $account->name(),
            'code' => $account->code(),
        ]);
    }
}
