<?php

namespace App\Listeners\Account;

use App\Events\Account\AccountCreated;
use Financys\Account\Application\History\SaveHistoryOnAccountCreated as ServiceSaveHistoryOnAccountCreated;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Events\attributes\Listener;

#[Listener(AccountCreated::class)]
class SaveHistoryOnAccountCreated implements ShouldQueue
{
    /**
     * Create the event listener.
     */
    public function __construct(
        public ServiceSaveHistoryOnAccountCreated $service
    )
    {
        //
    }

    /**
     * Handle the event.
     */
    public function handle(AccountCreated $event): void
    {
        ($this->service)($event->event);
    }
}
