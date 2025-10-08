<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use NotificationChannels\Fcm\FcmChannel;
use NotificationChannels\Fcm\FcmMessage;
use NotificationChannels\Fcm\Resources\Notification as FcmNotification;

class SubscriptionReminderNotification extends Notification
{
    use Queueable;

    protected int $daysLeft;

    /**
     * Create a new notification instance.
     */
    public function __construct(int $daysLeft)
    {
        $this->daysLeft = $daysLeft;
    }

    /**
     * تحديد القنوات التي سيتم إرسال الإشعار من خلالها.
     */
    public function via($notifiable)
    {
        return [FcmChannel::class];
    }

    /**
     * إرسال الإشعار عبر Firebase.
     */
    public function toFcm($notifiable)
    {
        return (new FcmMessage(
            notification: new FcmNotification(
                title: 'تذكير بانتهاء الاشتراك',
                body: "متبقي {$this->daysLeft} يوم على انتهاء اشتراكك. برجاء التجديد للاستمرار في الاستفادة من المميزات."
            )
        ))->custom([
            'android' => [
                'notification' => ['color' => '#FFA500'],
                'fcm_options' => ['analytics_label' => 'subscription_reminder'],
            ],
            'apns' => [
                'fcm_options' => ['analytics_label' => 'subscription_reminder'],
            ],
        ]);
    }
}
