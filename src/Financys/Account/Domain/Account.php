<?php

declare(strict_types=1);

namespace Financys\Account\Domain;

use Shared\Domain\Aggregate;
use Shared\Domain\Symbols;
use Shared\Domain\Uuid;

final class Account extends Aggregate
{
    public function __construct(
        private Uuid $id,
        private Uuid $userId,
        private AccountCode $code,
        private AccountName $name,
        private AccountBalance $balance
    ) {}

    public static function create(
        Uuid $id,
        Uuid $userId,
        AccountCode $code,
        AccountName $name,
        Symbols $symbol,
    ): self {
        $account = new self(
            $id,
            $userId,
            $code,
            $name,
            AccountBalance::create($symbol, '0')
        );

        $account->addEvent(AccountCreatedDomainEvent::create(
            Uuid::generate(),
            [
                'id' => $account->id(),
                'user_id' => $account->userId(),
                'code' => $account->code(),
                'name' => $account->name(),
                'currency' => $account->balance()->symbol(),
                'balance' => $account->balance()->amount(),
            ]
        ));

        return $account;
    }

    public function id(): string
    {
        return $this->id->value();
    }

    public function userId(): string
    {
        return $this->userId->value();
    }

    public function code(): string
    {
        return $this->code->value();
    }

    public function name(): string
    {
        return $this->name->value();
    }

    public function balance(): AccountBalance
    {
        return $this->balance;
    }

    public function isOwnedBy(Uuid $requestingUserId): bool
    {
        return $this->userId->equals($requestingUserId);
    }

    public function update(AccountName $name, AccountCode $code): void
    {
        $this->name = $name;
        $this->code = $code;

        $this->addEvent(AccountUpdatedDomainEvent::create(
            Uuid::generate(),
            $this->toArray()
        ));
    }

    public function rename(AccountName $name): void
    {
        $this->name = $name;
    }

    public function changeCode(AccountCode $code): void
    {
        $this->code = $code;
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id(),
            'user_id' => $this->userId(),
            'code' => $this->code(),
            'name' => $this->name(),
            'currency' => $this->balance()->symbol(),
            'balance' => $this->balance()->amount(),
        ];
    }
}
