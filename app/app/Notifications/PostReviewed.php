<?php

namespace App\Notifications;

use App\Enums\PostStatus;
use App\Models\Post;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Str;

/** Tells the shop owner their post was approved or rejected. */
class PostReviewed extends Notification
{
    public function __construct(public Post $post)
    {
    }

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $excerpt = '"'.Str::limit($this->post->body, 120).'"';

        if ($this->post->status === PostStatus::Approved) {
            return (new MailMessage)
                ->subject('Tu publicación ya está en el muro')
                ->line('Aprobamos tu publicación:')
                ->line($excerpt)
                ->action('Verla en el muro', route('tiendas.show', $this->post->shop))
                ->salutation('Hail the night . . .');
        }

        return (new MailMessage)
            ->subject('Tu publicación necesita cambios')
            ->line('Revisamos tu publicación y por ahora no la podemos publicar:')
            ->line($excerpt)
            ->line('**Motivo:** '.$this->post->rejection_reason)
            ->line('Puedes editarla desde tu panel y volver a enviarla.')
            ->action('Ir a mi panel', url('/tienda'))
            ->salutation('Hail the night . . .');
    }
}
