<?php

namespace App\Models;

use App\Support\Uploads;
use App\Support\YouTube;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable([
    'number', 'position', 'band', 'album', 'year', 'summary',
    'origin', 'released', 'recording', 'lineup', 'cover_credit',
    'origin_en', 'released_en', 'recording_en', 'lineup_en', 'cover_credit_en',
    'text_es', 'text_en', 'image_es', 'image_en', 'cover_image', 'youtube_url', 'is_published',
])]
class Ritual extends Model
{
    use SoftDeletes;

    protected function casts(): array
    {
        return [
            'year' => 'integer',
            'position' => 'integer',
            'is_published' => 'boolean',
        ];
    }

    /** URL segment for /rituales/{numero}, e.g. "ix". */
    public function slug(): string
    {
        return strtolower($this->number);
    }

    public function scopePublished(Builder $query): void
    {
        $query->where('is_published', true);
    }

    public function scopeOrdered(Builder $query): void
    {
        $query->orderBy('position');
    }

    /** Ficha rows in display order; empty values are skipped by the view. */
    private const FACT_LABELS = [
        'origin' => ['es' => 'ORIGEN', 'en' => 'ORIGIN'],
        'released' => ['es' => 'LANZAMIENTO', 'en' => 'RELEASED'],
        'recording' => ['es' => 'GRABACIÓN', 'en' => 'RECORDING'],
        'lineup' => ['es' => 'FORMACIÓN', 'en' => 'LINE-UP'],
        'cover_credit' => ['es' => 'PORTADA', 'en' => 'COVER'],
    ];

    /** Fact sheet with labels in $lang; an English value left empty falls back to the Spanish one. @return array<string, ?string> */
    public function factSheet(string $lang = 'es'): array
    {
        $sheet = [];

        foreach (self::FACT_LABELS as $field => $labels) {
            $value = $lang === 'en' ? ($this->{$field.'_en'} ?: $this->{$field}) : $this->{$field};
            $sheet[$labels[$lang === 'en' ? 'en' : 'es']] = $value;
        }

        return $sheet;
    }

    public function hasEnglishFactSheet(): bool
    {
        return collect(array_keys(self::FACT_LABELS))->contains(fn (string $field) => filled($this->{$field.'_en'}));
    }

    public function imageUrl(string $lang = 'es'): ?string
    {
        $path = $lang === 'en' ? ($this->image_en ?: $this->image_es) : ($this->image_es ?: $this->image_en);

        return Uploads::url($path);
    }

    /** Album cover uploaded in the panel; falls back to the Instagram image. */
    public function coverUrl(): ?string
    {
        return Uploads::url($this->cover_image) ?: $this->imageUrl('es');
    }

    public function hasCover(): bool
    {
        return filled($this->cover_image);
    }

    public function youtubeEmbedUrl(): ?string
    {
        return YouTube::embedUrl($this->youtube_url);
    }

    public function text(string $lang = 'es'): ?string
    {
        return $lang === 'en' ? $this->text_en : $this->text_es;
    }
}
