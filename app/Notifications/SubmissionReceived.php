<?php

namespace App\Notifications;

use App\Models\Submission;
use App\Notifications\Channels\WebhookChannel;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class SubmissionReceived extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public Submission $submission) {}

    /**
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return array_values(array_filter([
            filled(config('asa.notify_email')) ? 'mail' : null,
            filled(config('asa.wa_webhook_url')) ? WebhookChannel::class : null,
        ]));
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Pengajuan baru '.$this->submission->reference_code)
            ->line($this->summary())
            ->action('Buka kotak masuk pengajuan', url('/admin/pengajuan'));
    }

    /**
     * @return array<string, string>
     */
    public function toWebhook(object $notifiable): array
    {
        return ['text' => $this->summary()];
    }

    private function summary(): string
    {
        return sprintf(
            'Pengajuan baru %s (%s) dari %s, telepon %s.',
            $this->submission->reference_code,
            $this->submission->type->getLabel(),
            $this->submission->full_name,
            $this->submission->phone,
        );
    }
}
