<?php

declare(strict_types=1);

namespace Financys\Account\Application\List;

final class AccountLinterResponse
{
    public function __construct(
        public readonly array $accounts,
    ) {}
}
