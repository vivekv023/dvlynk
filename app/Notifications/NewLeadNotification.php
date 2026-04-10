<?php

namespace App\Notifications;

use App\Models\Lead;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class NewLeadNotification extends Notification
{
    use Queueable;

    public Lead $lead;

    public function __construct(Lead $lead)
    {
        $this->lead = $lead;
    }

    public function via(object $notifiable): array
    {
        return ['mail', 'database'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('New Lead Received - ' . config('app.name'))
            ->greeting('Hello ' . $notifiable->name . '!')
            ->line('You have received a new lead from your digital card.')
            ->line('**Lead Details:**')
            ->line('Name: ' . $this->lead->name)
            ->line('Email: ' . $this->lead->email)
            ->line('Phone: ' . ($this->lead->phone ?? 'Not provided'))
            ->line('Message: ' . ($this->lead->message ?? 'No message'))
            ->action('View Lead', route('leads.index'))
            ->line('Thank you for using ' . config('app.name') . '!');
    }

    public function toArray(object $notifiable): array
    {
        return [
            'title' => 'New Lead Received',
            'message' => $this->lead->name . ' (' . $this->lead->email . ') submitted a lead',
            'lead_id' => $this->lead->id,
        ];
    }
}
