<?php

namespace App\Notifications;

use App\Models\Review;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Str;

class ReviewModerated extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(
        protected Review $review,
        protected string $status,
        protected ?string $notes = null
    ) {}

    public function via(object $notifiable): array
    {
        return ['mail', 'database'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $statusLabel = Str::ucfirst($this->status);

        $message = (new MailMessage)
            ->subject("Status Moderasi Review: {$statusLabel}")
            ->greeting("Halo {$notifiable->name}!")
            ->line("Review kamu pada resep \"{$this->review->recipe->title}\" telah {$this->status} oleh tim moderasi.");

        if ($this->notes) {
            $message->line('Catatan moderator:')->line($this->notes);
        }

        $message->action('Lihat Resep', route('recipes.show', $this->review->recipe))
            ->line('Terima kasih telah berbagi masukan di komunitas Dapur Manis.');

        return $message;
    }

    public function toArray(object $notifiable): array
    {
        return [
            'review_id' => $this->review->id,
            'recipe_id' => $this->review->recipe_id,
            'status' => $this->status,
            'notes' => $this->notes,
        ];
    }
}
