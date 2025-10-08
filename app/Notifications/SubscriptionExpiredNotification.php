<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use NotificationChannels\Fcm\FcmChannel;
use NotificationChannels\Fcm\FcmMessage;
use NotificationChannels\Fcm\Resources\Notification as FcmNotification;

class SubscriptionExpiredNotification extends Notification
{
    use Queueable;

    /**
     * Create a new notification instance.
     */
    public function __construct()
    {
        //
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
                title: 'انتهى اشتراكك',
                body: 'لقد انتهت مدة اشتراكك. يرجى التجديد للاستفادة من كامل الميزات.'
            )
        ))->custom([
                    'android' => [
                        'notification' => ['color' => '#89CFF0'],
                        'fcm_options' => ['analytics_label' => 'subscription_expired'],
                    ],
                    'apns' => [
                        'notification' => ['color' => '#89CFF0'],
                        'fcm_options' => ['analytics_label' => 'subscription_expired'],
                    ],
                ]);
    }

    /**
     * بيانات الإشعار عند تخزينه في قاعدة البيانات (اختياري).
     */
    // public function toArray($notifiable): array
    // {
    //     return [
    //         'title' => 'انتهى اشتراكك',
    //         'body' => 'لقد انتهت مدة اشتراكك. يرجى التجديد للاستفادة من كامل الميزات.',
    //         'type' => 'subscription_expired',
    //     ];
    // }
}
