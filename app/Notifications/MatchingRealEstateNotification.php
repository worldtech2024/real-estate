<?php

namespace App\Notifications;

use App\Models\RealEstate;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use NotificationChannels\Fcm\FcmChannel;
use NotificationChannels\Fcm\FcmMessage;
use NotificationChannels\Fcm\Resources\Notification as FcmNotification;

class MatchingRealEstateNotification extends Notification
{
    use Queueable;
    protected $realEstate;
    /**
     * Create a new notification instance.
     */
    public function __construct(RealEstate $realEstate)
    {
        $this->realEstate = $realEstate;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via($notifiable)
    {
        return [FcmChannel::class];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toFcm($notifiable)
    {
        return (new FcmMessage(
            notification: new FcmNotification(
                title: __('messages.new_real_estate_match'),
                body: __('messages.real_estate_details', [
                    'title' => $this->realEstate->title,
                    'price' => $this->realEstate->price,
                ])
            )
        ))
            ->custom([
                'android' => [
                    'notification' => ['color' => '#0A0A0A'],
                    'fcm_options' => ['analytics_label' => 'real_estate_match'],
                ],
                'apns' => [
                    'fcm_options' => ['analytics_label' => 'real_estate_match'],
                ],
            ]);
    }

    /**
     * تحويل الإشعار إلى مصفوفة (اختياري).
     */
    // public function toArray($notifiable): array
    // {
    //     return [
    //         'real_estate_id' => $this->realEstate->id,
    //         'title' => $this->realEstate->title,
    //         'price' => $this->realEstate->price,
    //     ];
    // }
}