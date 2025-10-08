<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;
use NotificationChannels\Fcm\FcmChannel;
use NotificationChannels\Fcm\FcmMessage;
use NotificationChannels\Fcm\Resources\Notification as FcmNotification;

class ComplaintRepliedNotification extends Notification
{
    use Queueable;

    /**
     * Create a new notification instance.
     */
    protected $complain;

    public function __construct($complain)
    {
        $this->complain = $complain;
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
                title: 'تم الرد على شكواك',
                body: $this->complain->reply
            )
        ))
            ->custom([
                'android' => [
                    'notification' => ['color' => '#89CFF0'],
                    'fcm_options' => ['analytics_label' => 'analytics'],
                ],
                'apns' => [
                    'notification' => ['color' => '#89CFF0'],
                    'fcm_options' => ['analytics_label' => 'analytics'],
                ],
            ]);
    }
}
