<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Minishlink\WebPush\Subscription;
use Minishlink\WebPush\WebPush;

class PushSender
{
    /** True if at least one of the user's browsers accepted the message. */
    public function send(int $userId, string $title, string $body): bool
    {
        $push = new WebPush(['VAPID' => [
            'subject' => 'mailto:admin@example.com',
            'publicKey' => config('webpush.public'),
            'privateKey' => config('webpush.private'),
        ]]);
        $ok = false;

        foreach (DB::table('push_subscriptions')->where('user_id', $userId)->get() as $s) {
            $report = $push->sendOneNotification(
                Subscription::create(['endpoint' => $s->endpoint, 'keys' => ['p256dh' => $s->p256dh, 'auth' => $s->auth]]),
                json_encode(['title' => $title, 'body' => $body])
            );
            if ($report->isSubscriptionExpired()) {
                DB::table('push_subscriptions')->where('id', $s->id)->delete();
            }
            $ok = $ok || $report->isSuccess();
        }

        return $ok;
    }
}
