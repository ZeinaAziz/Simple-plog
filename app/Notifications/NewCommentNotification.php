<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\BroadcastMessage;

class NewCommentNotification extends Notification implements ShouldQueue
{
    use Queueable;

    protected $comment;
    protected $post;

    public function __construct($comment, $post)
    {
        $this->comment = $comment;
        $this->post    = $post;
    }

    public function via($notifiable)
    {
        return ['database','broadcast']; // database => store & broadcast => realtime
    }

    public function toArray($notifiable)
    {
        return [ 
            'message'  => "New Comment On Your Post {$this->comment->body}",
            'post_id'  => $this->post->id,
        ];
    }

    public function toBroadcast($notifiable)
    {
        return new BroadcastMessage([
            'message'  => "New Comment On Your Post {$this->comment->body}",
            'post_id'  => $this->post->id,
        ]);
    }
}
