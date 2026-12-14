<?php

declare(strict_types=1);

namespace Tests\Unit\Financys\Account\Application\History;

use Financys\Account\Application\History\AccountHistoryCreator;
use Financys\Account\Domain\AccountHistoryRepository;
use Tests\TestCase;
use Tests\Unit\Financys\Account\Domain\AccountMother;

final class AccountHistoryCreatorTest extends TestCase
{
    public function test_it_creates_account_history(): void
    {
        $request = AccountHistoryCreatorRequestMother::create();
        $account = AccountMother::build(
            $request->accountId,
            $request->userId,
            $request->code,
            $request->name,
            $request->currency,
            $request->balance
        );

        $historyRepository = $this->mock(AccountHistoryRepository::class);
        $historyRepository->shouldReceive('save')
            ->once()
            ->with($this->similarTo($account))
            ->andReturnNull();

        (new AccountHistoryCreator($historyRepository))($request);
    }
}