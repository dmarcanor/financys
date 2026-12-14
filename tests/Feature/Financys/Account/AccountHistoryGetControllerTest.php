<?php

declare(strict_types=1);

namespace Tests\Feature\Financys\Account;

use App\Models\Account;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;
use Tests\Unit\Financys\Account\Domain\AccountMother;

final class AccountHistoryGetControllerTest extends TestCase
{
    use DatabaseTransactions;

    #[Override]
    protected function setUp(): void
    {
        parent::setUp();
        $this->createUser();
    }

    public function test_it_should_get_account_history(): void
    {
        $account = AccountMother::create(userId: $this->user->id);

        Account::factory()->create([
            'id' => $account->id(),
            'user_id' => $account->userId(),
            'name' => $account->name(),
            'code' => $account->code(),
            'balance' => $account->balance()->amount(),
            'currency' => $account->balance()->symbol(),
        ]);

        DB::connection('mongodb')->table('history.accounts')->insert([
            'account_id' => $account->id(),
            'user_id' => $account->userId(),
            'name' => 'Old Name',
            'code' => 'OLD',
            'balance' => '100.00',
            'currency' => $account->balance()->symbol(),
            'datetime' => now()->subDay(),
        ]);

        $response = $this
            ->withHeader('Authorization', "Bearer {$this->token()}")
            ->get("api/account/{$account->id()}/history");

        $json = $response->json();

        expect($json)->toHaveKeys(['error', 'body.history']);
        expect($json['error'])->toBe([]);
        expect($json['body']['history'])->toHaveCount(1);
        expect($json['body']['history'][0])->toHaveKeys(['account_id', 'user_id', 'name', 'code', 'balance', 'currency', 'datetime']);
        expect($json['body']['history'][0]['name'])->toBe('Old Name');
        expect($response->status())->toBe(200);
    }

    public function test_it_should_return_empty_history_when_no_history_exists(): void
    {
        $account = AccountMother::create(userId: $this->user->id);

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
            ->get("api/account/{$account->id()}/history");

        $json = $response->json();

        expect($json)->toHaveKeys(['error', 'body.history']);
        expect($json['error'])->toBe([]);
        expect($json['body']['history'])->toBe([]);
        expect($response->status())->toBe(200);
    }

    public function test_it_should_return_not_found_when_account_does_not_exist(): void
    {
        $accountId = fake()->uuid();

        $response = $this
            ->withHeader('Authorization', "Bearer {$this->token()}")
            ->get("api/account/{$accountId}/history");

        $json = $response->json();

        expect($json)->toHaveKeys(['error', 'body']);
        expect($json['body'])->toBe([]);
        expect($json['error'])->toBe(["Account with ID {$accountId} not found."]);
        expect($response->status())->toBe(404);
    }

    public function test_it_should_return_not_found_when_account_is_owned_by_another_user(): void
    {
        $account = AccountMother::create(userId: $this->user->id);

        Account::factory()->create([
            'id' => $account->id(),
            'user_id' => $account->userId(),
            'name' => $account->name(),
            'code' => $account->code(),
            'balance' => $account->balance()->amount(),
            'currency' => $account->balance()->symbol(),
        ]);

        $otherUser = User::factory()->create();
        $otherUserToken = auth()->login($otherUser);

        $response = $this
            ->withHeader('Authorization', "Bearer {$otherUserToken}")
            ->get("api/account/{$account->id()}/history");

        $json = $response->json();

        expect($json)->toHaveKeys(['error', 'body']);
        expect($json['body'])->toBe([]);
        expect($json['error'])->toBe(["Account with ID {$account->id()} not found."]);
        expect($response->status())->toBe(404);
    }
}
