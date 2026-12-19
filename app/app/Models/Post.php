<?php

namespace App\Models;

use App\Enums\PostStatus;
use App\Observers\PostObserver;
use App\Support\Uploads;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

#[ObservedBy(PostObserver::class)]
#[Fillable(['shop_id', 'body', 'image', 'status', 'rejection_reason', 'reviewed_by', 'reviewed_at', 'published_at'])]
class Post extends Model
{
    use SoftDeletes;

    protected $attributes = [
        'status' => 'pending',
    ];

    protected function casts(): array
    {
        return [
            'status' => PostStatus::class,
            'reviewed_at' => 'datetime',
            'published_at' => 'datetime',
        ];
    }

    public function shop(): BelongsTo
    {
        return $this->belongsTo(Shop::class);
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    /** Approved posts of active shops, newest first: what the public wall shows. */
    public function scopeVisible(Builder $query): void
    {
        $query->where('status', PostStatus::Approved)
            ->whereHas('shop', fn (Builder $q) => $q->where('is_active', true))
            ->latest('published_at');
    }

    public function approve(User $reviewer): void
    {
        $this->forceFill([
            'status' => PostStatus::Approved,
            'rejection_reason' => null,
            'reviewed_by' => $reviewer->id,
            'reviewed_at' => now(),
            'published_at' => $this->published_at ?? now(),
        ])->save();
    }

    public function reject(User $reviewer, string $reason): void
    {
        $this->forceFill([
            'status' => PostStatus::Rejected,
            'rejection_reason' => $reason,
            'reviewed_by' => $reviewer->id,
            'reviewed_at' => now(),
        ])->save();
    }

    public function imageUrl(): ?string
    {
        return Uploads::url($this->image);
    }
}
