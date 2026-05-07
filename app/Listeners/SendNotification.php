<?php

namespace App\Listeners;

use App\Events\PostCreated;
use App\Jobs\SendPostMailJob;

class SendNotification
{
    public function __construct()
    {
    }

    public function handle(PostCreated $event): void
    {
        \Log::info('Listener fired');

        SendPostMailJob::dispatch($event->post);
    }
}
