<?php

namespace App\Listeners;

use App\Support\Letterhead;
use App\Support\SafeOutboundMail;
use Illuminate\Mail\Events\MessageSending;

class PrepareOutboundMail
{
    public function handle(MessageSending $event): void
    {
        SafeOutboundMail::apply($event->message, Letterhead::fontStack('email'));
    }
}
