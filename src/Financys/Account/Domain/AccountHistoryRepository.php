<?php

declare(strict_types= 1);

namespace Financys\Account\Domain;

interface AccountHistoryRepository
{
    public function save(Account $account): void;

    public function findHistoryByAccountId(string $accountId): array;
}