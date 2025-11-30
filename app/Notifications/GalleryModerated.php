<?php

namespace App\Notifications;

use App\Models\Gallery;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Str;

class GalleryModerated extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(
        protected Gallery $gallery,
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
            ->subject("Status Moderasi Galeri: {$statusLabel}")
            ->greeting("Halo {$notifiable->name}!")
            ->line("Galeri \"{$this->gallery->title}\" telah {$this->status} oleh tim moderasi Dapur Manis.");

        if ($this->notes) {
            $message->line('Catatan moderator:')->line($this->notes);
        }

        $message->action('Lihat Galeri', route('gallery.show', $this->gallery))
            ->line('Terima kasih telah menjadi bagian dari komunitas Dapur Manis.');

        return $message;
    }

    public function toArray(object $notifiable): array
    {
        return [
            'gallery_id' => $this->gallery->id,
            'title' => $this->gallery->title,
            'status' => $this->status,
            'notes' => $this->notes,
        ];
    }
}
