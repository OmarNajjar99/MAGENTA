<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use App\Models\User;
use App\Models\Offer;

class OfferNotification extends Notification
{
    use Queueable;
    protected $offer, $user;

    /**
     * Create a new notification instance.
     */
    public function __construct(Offer $offer, User $user)
    {
        $this->offer = $offer;
        $this->user = $user;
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
            'title' => 'Hi, ' . $this->user->name,
            'body' => 'The new offer has come. Get the Offer ' . $this->offer->name . ' Now by the promo code:' . $this->offer->promo_code . '.',
            'offerURL' => '/offers',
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
