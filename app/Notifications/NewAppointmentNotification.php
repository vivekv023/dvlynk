<?php

namespace App\Notifications;

use App\Models\Appointment;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class NewAppointmentNotification extends Notification
{
    use Queueable;

    public Appointment $appointment;

    public function __construct(Appointment $appointment)
    {
        $this->appointment = $appointment;
    }

    public function via(object $notifiable): array
    {
        return ['mail', 'database'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('New Appointment Booked - ' . config('app.name'))
            ->greeting('Hello ' . $notifiable->name . '!')
            ->line('You have a new appointment booked from your digital card.')
            ->line('**Appointment Details:**')
            ->line('Name: ' . $this->appointment->name)
            ->line('Email: ' . $this->appointment->email)
            ->line('Phone: ' . ($this->appointment->phone ?? 'Not provided'))
            ->line('Date & Time: ' . \Carbon\Carbon::parse($this->appointment->scheduled_at)->format('F d, Y h:i A'))
            ->line('Notes: ' . ($this->appointment->notes ?? 'No notes'))
            ->action('View Appointments', route('appointments.index'))
            ->line('Thank you for using ' . config('app.name') . '!');
    }

    public function toArray(object $notifiable): array
    {
        return [
            'title' => 'New Appointment Booked',
            'message' => $this->appointment->name . ' booked an appointment for ' . \Carbon\Carbon::parse($this->appointment->scheduled_at)->format('F d, Y h:i A'),
            'appointment_id' => $this->appointment->id,
        ];
    }
}
