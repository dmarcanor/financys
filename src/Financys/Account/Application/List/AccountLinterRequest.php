<?php

declare(strict_types=1);

namespace Financys\Account\Application\List;

final readonly class AccountLinterRequest
{
    public function __construct(
        public string $requestingUserId,
    ) {}
}
