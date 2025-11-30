<?php

namespace App\Notifications;

use App\Models\Review;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ReviewReplied extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(protected Review $review)
    {
    }

    public function via(object $notifiable): array
    {
        return ['mail', 'database'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $recipe = $this->review->recipe;

        return (new MailMessage)
            ->subject('Balasan dari Penulis Resep')
            ->greeting("Halo {$notifiable->name}!")
            ->line("Penulis resep \"{$recipe?->title}\" telah membalas ulasan kamu.")
            ->line('Balasan:')
            ->line($this->review->author_reply ?? '-')
            ->action('Lihat Resep', route('recipes.show', $recipe))
            ->line('Terima kasih sudah aktif berbagi di komunitas Dapur Manis.');
    }

    public function toArray(object $notifiable): array
    {
        return [
            'review_id' => $this->review->id,
            'recipe_id' => $this->review->recipe_id,
            'author_reply' => $this->review->author_reply,
        ];
    }
}
