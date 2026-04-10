<?php

namespace App\Notifications;

use App\Models\Conversation;
use App\Models\Message;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Support\Str;

class NewMessageNotification extends Notification implements ShouldQueue
{
    use Queueable;

    protected Conversation $conversation;
    protected Message $message;

    public function __construct(Conversation $conversation, Message $message)
    {
        $this->conversation = $conversation;
        $this->message = $message;
    }

    public function via(object $notifiable): array
    {
        return ['mail', 'database'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('New Message from ' . $this->conversation->visitor_name)
            ->greeting('Hello ' . $notifiable->name . '!')
            ->line('You have received a new message on your digital card.')
            ->line('**From:** ' . $this->conversation->visitor_name)
            ->line('**Message:** ' . Str::limit($this->message->content, 200))
            ->action('View Conversation', route('dashboard.conversations.show', $this->conversation->id))
            ->line('Thank you for using our application!');
    }

    public function toArray(object $notifiable): array
    {
        return [
            'conversation_id' => $this->conversation->id,
            'visitor_name' => $this->conversation->visitor_name,
            'visitor_email' => $this->conversation->visitor_email,
            'message_preview' => Str::limit($this->message->content, 100),
            'card_id' => $this->conversation->card_id,
        ];
    }
}
