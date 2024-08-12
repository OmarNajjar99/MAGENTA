<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use App\Models\User;

class OrderNotification extends Notification
{
    protected $cart, $title, $body, $actionURL;
    use Queueable;

    /**
     * Create a new notification instance.
     */
    public function __construct(array $cart, string $title, string $body, string $actionURL)
    {
        $this->cart = $cart;
        $this->title = $title;
        $this->body = $body;
        $this->actionURL = $actionURL;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['database'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toDatabase($notifiable)
    {
        return [
            'title' => $this->title,
            'body' => $this->body,
            'orderDetails' => $this->cart,
            'actionURL' => $this->actionURL,
        ];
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