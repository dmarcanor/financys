<?php

declare(strict_types=1);

namespace Financys\Account\Application\History;

use Financys\Account\Domain\AccountCreatedDomainEvent;

final class SaveHistoryOnAccountCreated
{
    public function __construct(
        private AccountHistoryCreator $historyCreator,
    ) {}

    public function __invoke(AccountCreatedDomainEvent $event): void
    {
        $payload = $event->payload();

        ($this->historyCreator)(new AccountHistoryCreatorRequest(
            $payload['id'],
            $payload['user_id'],
            $payload['code'],
            $payload['name'],
            $payload['currency'],
            $payload['balance'],
        ));
    }
}