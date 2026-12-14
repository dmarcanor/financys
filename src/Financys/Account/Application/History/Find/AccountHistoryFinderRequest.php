<?php

declare(strict_types=1);

namespace Financys\Account\Application\History\Find;

final readonly class AccountHistoryFinderRequest
{
    public function __construct(
        public string $accountId,
        public string $userId,
    ) {}
}
