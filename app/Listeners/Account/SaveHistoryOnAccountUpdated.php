<?php

namespace App\Listeners\Account;

use App\Events\Account\AccountUpdated;
use Financys\Account\Application\History\SaveHistoryOnAccountUpdated as ServiceSaveHistoryOnAccountUpdated;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Events\attributes\Listener;

#[Listener(AccountUpdated::class)]
class SaveHistoryOnAccountUpdated implements ShouldQueue
{
    /**
     * Create the event listener.
     */
    public function __construct(
        public ServiceSaveHistoryOnAccountUpdated $service
    )
    {
        //
    }

    /**
     * Handle the event.
     */
    public function handle(AccountUpdated $event): void
    {
        ($this->service)($event->event);
    }
}
