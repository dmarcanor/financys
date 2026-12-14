<?php

declare(strict_types=1);

namespace Financys\Account\Application\History;

final readonly class AccountHistoryCreatorRequest
{
    public function __construct(
        public string $accountId,
        public string $userId,
        public string $code,
        public string $name,
        public string $currency,
        public string $balance,
    ) {}
}