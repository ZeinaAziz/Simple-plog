<?php

namespace App\Listeners;

use App\Models\V1\User;
use App\Events\PostCreated;
use Illuminate\Bus\Queueable;
use Illuminate\Queue\InteractsWithQueue;
use App\Notifications\NewPostNotification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\Notification;

class SendPostNotification  implements ShouldQueue
{
    use Queueable;
    /**
     * Create the event listener.
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     */
    public function handle(PostCreated $event)
    {
        User::chunk(
            200, 
            function ($users) use ($event) {    // $users => 200
            Notification::send($users, new NewPostNotification($event->post));
            }
        );
    }
}
