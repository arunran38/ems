<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class NotifyAdmin extends Notification
{
    use Queueable;
    public $validatedData;

    /**
     * Create a new notification instance.
     */
    public function __construct($validatedData)
    {
        $this->validatedData = $validatedData;
    }

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
                    ->line('A new employee has been added with the following details:')
                    ->line('Name: ' . $this->validatedData['name'])
                    ->line('Email: ' . $this->validatedData['email'])
                    ->line('password: ' . $this->validatedData['password'])
                    ->line('Designation: ' . $this->validatedData['designation'])
                    ->line('Phone: ' . $this->validatedData['phone'])
                    ->line('Date of Joining: ' . $this->validatedData['date_of_joining'])
                    ->line('Thank you for using our application!');
    }
    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            //
        ];
    }
}