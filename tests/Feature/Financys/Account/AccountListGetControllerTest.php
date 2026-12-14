<?php

declare(strict_types=1);

namespace Tests\Feature\Financys\Account;

use App\Models\Account;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;
use Tests\Unit\Financys\Account\Domain\AccountMother;

final class AccountListGetControllerTest extends TestCase
{
    use DatabaseTransactions;

    #[Override]
    protected function setUp(): void
    {
        parent::setUp();
        $this->createUser();
    }

    public function test_it_should_list_accounts_for_the_authenticated_user(): void
    {
        $account1 = AccountMother::create(userId: $this->user->id);
        $account2 = AccountMother::create(userId: $this->user->id);

        Account::factory()->create([
            'id' => $account1->id(),
            'user_id' => $account1->userId(),
            'name' => $account1->name(),
            'code' => $account1->code(),
            'balance' => $account1->balance()->amount(),
            'currency' => $account1->balance()->symbol(),
        ]);

        Account::factory()->create([
            'id' => $account2->id(),
            'user_id' => $account2->userId(),
            'name' => $account2->name(),
            'code' => $account2->code(),
            'balance' => $account2->balance()->amount(),
            'currency' => $account2->balance()->symbol(),
        ]);

        $response = $this
            ->withHeader('Authorization', "Bearer {$this->token()}")
            ->get('api/account');

        $json = $response->json();

        expect($json)->toHaveKeys(['error', 'body.accounts']);
        expect($json['error'])->toBe([]);
        expect($json['body']['accounts'])->toHaveCount(2);
        expect($json['body']['accounts'][0])->toHaveKeys(['id', 'userId', 'code', 'name', 'balance', 'currency']);
        expect($response->status())->toBe(200);
    }

    public function test_it_should_return_empty_array_when_user_has_no_accounts(): void
    {
        $response = $this
            ->withHeader('Authorization', "Bearer {$this->token()}")
            ->get('api/account');

        $json = $response->json();

        expect($json)->toHaveKeys(['error', 'body.accounts']);
        expect($json['error'])->toBe([]);
        expect($json['body']['accounts'])->toBe([]);
        expect($response->status())->toBe(200);
    }

    public function test_it_should_not_return_accounts_from_other_users(): void
    {
        $otherUser = User::factory()->create();
        $account = AccountMother::create(userId: $otherUser->id);

        Account::factory()->create([
            'id' => $account->id(),
            'user_id' => $account->userId(),
            'name' => $account->name(),
            'code' => $account->code(),
            'balance' => $account->balance()->amount(),
            'currency' => $account->balance()->symbol(),
        ]);

        $response = $this
            ->withHeader('Authorization', "Bearer {$this->token()}")
            ->get('api/account');

        $json = $response->json();

        expect($json['body']['accounts'])->toBe([]);
        expect($response->status())->toBe(200);
    }
}
