<?php

declare(strict_types=1);

namespace Tests\Unit\Financys\Account\Application\List;

use Financys\Account\Application\List\AccountLinter;
use Financys\Account\Application\List\AccountLinterRequest;
use Financys\Account\Domain\Account;
use Financys\Account\Domain\AccountRepository;
use Tests\TestCase;
use Tests\Unit\Financys\Account\Domain\AccountMother;

final class AccountLinterTest extends TestCase
{
    public function test_it_should_list_accounts_for_a_user(): void
    {
        $userId = fake()->uuid();
        $account1 = AccountMother::create(userId: $userId);
        $account2 = AccountMother::create(userId: $userId);

        $repository = $this->createMock(AccountRepository::class);
        $repository
            ->method('findByUserId')
            ->with($userId)
            ->willReturn([$account1, $account2]);

        $linter = new AccountLinter($repository);
        $response = $linter(new AccountLinterRequest($userId));

        expect($response->accounts)->toHaveCount(2);
        expect($response->accounts[0])->toBe([
            'id' => $account1->id(),
            'userId' => $account1->userId(),
            'code' => $account1->code(),
            'name' => $account1->name(),
            'balance' => $account1->balance()->amount(),
            'currency' => $account1->balance()->symbol(),
        ]);
        expect($response->accounts[1])->toBe([
            'id' => $account2->id(),
            'userId' => $account2->userId(),
            'code' => $account2->code(),
            'name' => $account2->name(),
            'balance' => $account2->balance()->amount(),
            'currency' => $account2->balance()->symbol(),
        ]);
    }

    public function test_it_should_return_empty_array_when_user_has_no_accounts(): void
    {
        $userId = fake()->uuid();

        $repository = $this->createMock(AccountRepository::class);
        $repository
            ->method('findByUserId')
            ->with($userId)
            ->willReturn([]);

        $linter = new AccountLinter($repository);
        $response = $linter(new AccountLinterRequest($userId));

        expect($response->accounts)->toBe([]);
    }
}
