<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;
use App\Models\Ticket;

class TicketStatusUpdated extends Notification
{
    use Queueable;

    protected $ticket;

    public function __construct(Ticket $ticket)
    {
        $this->ticket = $ticket;
    }

    public function via($notifiable)
    {
        return ['mail'];
    }

    public function toMail($notifiable)
    {
        return (new MailMessage)
            ->subject('Ticket Status Updated')
            ->greeting('Hello ' . $notifiable->name)
            ->line('The status of your ticket "' . $this->ticket->title . '" has been updated to "' . $this->ticket->status . '".')
            ->action('View Ticket', url('/tickets/' . $this->ticket->id))
            ->line('Thank you for using our ticket system!');
    }
}
