<?php

use App\Models\User;
use App\Models\Subscription;
use Illuminate\Support\Facades\Log;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;
use App\Notifications\SubscriptionExpiredNotification;
use App\Notifications\SubscriptionReminderNotification;

// Artisan::command('inspire', function () {
//     $this->comment(Inspiring::quote());
// })->purpose('Display an inspiring quote');

Schedule::call(function () {
    Log::info('Job ran');
    $users = User::whereNotNull('date_subscribe')->get();

    foreach ($users as $user) {
        $daysPassed = now()->diffInDays($user->date_subscribe, true);
        $duration   = 30;
        $daysLeft   = $duration - $daysPassed;

        if ($daysLeft <= 0) {
            // $user->notify(new SubscriptionExpiredNotification());
        } elseif ($daysLeft <= 30) {
            // $user->notify(new SubscriptionReminderNotification($daysLeft));
        }
    }
})->daily();
// to run job in server vps (crontab -e)
// sec min hour day month dayOfWeek command * * * * * cd /var/www/html && php artisan schedule:run >> /dev/null 2>&1

Artisan::command('subscriptions:check', function () {
    $subscriptions = Subscription::all();

    foreach ($subscriptions as $subscription) {
        $daysPassed = now()->diffInDays($subscription->start_date);
        Log::info("اشتراك رقم {$subscription->id} مر عليه {$daysPassed} يوم");
    }
})->describe('Check subscription days passed');

