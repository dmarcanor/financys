<?php

declare(strict_types=1);

namespace Tests\Unit\Financys\Account\Application\History;

use Financys\Account\Application\History\AccountHistoryCreatorRequest;

final class AccountHistoryCreatorRequestMother
{
    public static function create(
        ?string $accountId = null,
        ?string $userId = null,
        ?string $code = null,
        ?string $name = null,
        ?string $currency = null,
        ?string $balance = null,
    ): AccountHistoryCreatorRequest {
        return new AccountHistoryCreatorRequest(
            $accountId ?? fake()->uuid,
            $userId ?? fake()->uuid,
            $code ?? fake()->word,
            $name ?? fake()->name,
            $currency ?? fake()->randomElement(['bs', 'usd']),
            $balance ?? (string)fake()->randomFloat(8)
        );
    }
}
