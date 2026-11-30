<?php

namespace App\Notifications\Channels;

use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\Http;

class WebhookChannel
{
    public function send(object $notifiable, Notification $notification): void
    {
        Http::timeout(5)->post(config('asa.wa_webhook_url'), $notification->toWebhook($notifiable))->throw();
    }
}
