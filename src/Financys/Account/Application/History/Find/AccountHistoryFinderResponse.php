<?php

declare(strict_types=1);

namespace Financys\Account\Application\History\Find;

final readonly class AccountHistoryFinderResponse
{
    public function __construct(
        public array $history,
    ) {}
}
