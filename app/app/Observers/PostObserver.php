<?php

namespace App\Observers;

use App\Enums\PostStatus;
use App\Mail\PostSubmitted;
use App\Models\Post;
use App\Notifications\PostReviewed;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Throwable;

/**
 * Mail side effects of the moderation flow, wherever the change comes from
 * (admin table actions, admin edit page or the shop's own panel).
 */
class PostObserver
{
    public function created(Post $post): void
    {
        if ($post->status === PostStatus::Pending) {
            $this->notifyTeam($post);
        }
    }

    public function updated(Post $post): void
    {
        if (! $post->wasChanged('status')) {
            return;
        }

        match ($post->status) {
            PostStatus::Pending => $this->notifyTeam($post),
            PostStatus::Approved, PostStatus::Rejected => $this->notifyShop($post),
        };
    }

    private function notifyTeam(Post $post): void
    {
        $to = setting('notification_email');

        if (blank($to)) {
            return;
        }

        $this->safely(fn () => Mail::to($to)->send(new PostSubmitted($post->loadMissing('shop'))), $post);
    }

    private function notifyShop(Post $post): void
    {
        $owner = $post->loadMissing('shop.user')->shop?->user;

        if ($owner === null || ! $owner->is_active) {
            return;
        }

        $this->safely(fn () => $owner->notify(new PostReviewed($post)), $post);
    }

    private function safely(callable $send, Post $post): void
    {
        try {
            $send();
        } catch (Throwable $e) {
            Log::error('No se pudo enviar el aviso de publicación', ['post_id' => $post->id, 'error' => $e->getMessage()]);
        }
    }
}
