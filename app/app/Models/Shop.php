<?php

namespace App\Models;

use App\Enums\PostStatus;
use App\Models\Concerns\HasUniqueSlug;
use App\Support\Uploads;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

#[Fillable([
    'user_id', 'category_id', 'commune_id', 'name', 'slug', 'tagline', 'description', 'logo',
    'address', 'opening_hours', 'instagram', 'whatsapp', 'is_featured', 'banner_position', 'is_active',
])]
class Shop extends Model
{
    use HasUniqueSlug, SoftDeletes;

    protected function casts(): array
    {
        return [
            'is_featured' => 'boolean',
            'is_active' => 'boolean',
            'banner_position' => 'integer',
        ];
    }

    protected function slugSource(): string
    {
        return $this->name;
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function commune(): BelongsTo
    {
        return $this->belongsTo(Commune::class);
    }

    public function posts(): HasMany
    {
        return $this->hasMany(Post::class);
    }

    public function approvedPosts(): HasMany
    {
        return $this->posts()->where('status', PostStatus::Approved)->latest('published_at');
    }

    public function scopeActive(Builder $query): void
    {
        $query->where('is_active', true);
    }

    /** Shops marked by hand for the home banner, in the chosen order. */
    public function scopeFeatured(Builder $query): void
    {
        $query->active()->where('is_featured', true)
            ->orderByRaw('banner_position IS NULL')
            ->orderBy('banner_position')
            ->orderBy('name');
    }

    public function initial(): string
    {
        return Str::upper(Str::substr($this->name, 0, 1));
    }

    public function logoUrl(): ?string
    {
        return Uploads::url($this->logo);
    }

    public function instagramUrl(): ?string
    {
        $handle = ltrim((string) $this->instagram, '@ ');

        return $handle !== '' ? 'https://www.instagram.com/'.$handle : null;
    }

    public function whatsappUrl(): ?string
    {
        $digits = preg_replace('/\D+/', '', (string) $this->whatsapp);

        return $digits !== '' ? 'https://wa.me/'.$digits : null;
    }
}
