<?php

declare(strict_types=1);

namespace Tests\Unit\Financys\Account\Application\History\Find;

use Financys\Account\Application\History\Find\AccountHistoryFinder;
use Financys\Account\Application\History\Find\AccountHistoryFinderRequest;
use Financys\Account\Domain\AccountHistoryRepository;
use Financys\Account\Domain\AccountNotFound;
use Financys\Account\Domain\AccountNotOwnedByUser;
use Financys\Account\Domain\AccountRepository;
use Mockery;
use Tests\TestCase;
use Tests\Unit\Financys\Account\Domain\AccountMother;

class AccountHistoryFinderTest extends TestCase
{
    private AccountHistoryFinder $finder;
    private $repository;
    private $historyRepository;

    protected function setUp(): void
    {
        parent::setUp();
        $this->repository = Mockery::mock(AccountRepository::class);
        $this->historyRepository = Mockery::mock(AccountHistoryRepository::class);
        $this->finder = new AccountHistoryFinder($this->repository, $this->historyRepository);
    }

    public function test_it_should_find_account_history(): void
    {
        $account = AccountMother::create();
        $history = [
            ['id' => $account->id(), 'name' => 'Old Name 1', 'datetime' => '2024-01-01 00:00:00'],
            ['id' => $account->id(), 'name' => 'Old Name 2', 'datetime' => '2024-01-02 00:00:00'],
        ];

        $this->repository->shouldReceive('find')
            ->with($account->id())
            ->once()
            ->andReturn($account);

        $this->historyRepository->shouldReceive('findHistoryByAccountId')
            ->with($account->id())
            ->once()
            ->andReturn($history);

        $request = new AccountHistoryFinderRequest($account->id(), $account->userId());

        $response = ($this->finder)($request);

        $this->assertEquals($history, $response->history);
    }

    public function test_it_should_throw_exception_when_account_not_found(): void
    {
        $accountId = 'non-existent-id';
        $userId = 'user-id';

        $this->repository->shouldReceive('find')
            ->with($accountId)
            ->once()
            ->andReturnNull();

        $this->expectException(AccountNotFound::class);
        $this->expectExceptionMessage("Account with ID {$accountId} not found.");

        $request = new AccountHistoryFinderRequest($accountId, $userId);
        ($this->finder)($request);
    }

    public function test_it_should_throw_exception_when_user_does_not_own_account(): void
    {
        $account = AccountMother::create();
        $differentUserId = fake()->uuid();

        $this->repository->shouldReceive('find')
            ->with($account->id())
            ->once()
            ->andReturn($account);

        $this->expectException(AccountNotOwnedByUser::class);
        $this->expectExceptionMessage("Account with ID {$account->id()} is not owned by the requesting user.");

        $request = new AccountHistoryFinderRequest($account->id(), $differentUserId);
        ($this->finder)($request);
    }
}
