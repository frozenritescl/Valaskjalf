<?php

namespace App\Models;

use App\Models\Concerns\HasUniqueSlug;
use App\Support\Uploads;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable(['date', 'time', 'name', 'slug', 'venue', 'city', 'description', 'image', 'band_logos', 'tickets_url', 'is_published'])]
class Concert extends Model
{
    use HasUniqueSlug, SoftDeletes;

    private const MONTHS = ['ENE', 'FEB', 'MAR', 'ABR', 'MAY', 'JUN', 'JUL', 'AGO', 'SEP', 'OCT', 'NOV', 'DIC'];

    protected function casts(): array
    {
        return [
            'date' => 'date',
            'band_logos' => 'array',
            'is_published' => 'boolean',
        ];
    }

    protected function slugSource(): string
    {
        return $this->date?->format('Y-m-d').' '.$this->name;
    }

    /** Published concerts from today on (America/Santiago), past dates drop off automatically. */
    public function scopeUpcoming(Builder $query): void
    {
        $query->where('is_published', true)
            ->whereDate('date', '>=', now()->toDateString())
            ->orderBy('date')
            ->orderBy('time');
    }

    public function dayLabel(): string
    {
        return $this->date->format('d');
    }

    public function monthLabel(): string
    {
        return self::MONTHS[$this->date->month - 1];
    }

    public function timeLabel(): ?string
    {
        return $this->time ? substr($this->time, 0, 5) : null;
    }

    /** ENTRADAS goes to the ticket site when there is one, otherwise to the concert page. */
    public function ticketsHref(): string
    {
        return $this->tickets_url ?: route('conciertos.show', $this);
    }

    public function hasExternalTickets(): bool
    {
        return filled($this->tickets_url);
    }

    public function imageUrl(): ?string
    {
        return Uploads::url($this->image);
    }

    /** Public URLs of the band logos, in the order set in the panel. @return list<string> */
    public function logoUrls(): array
    {
        return array_values(array_filter(array_map(Uploads::url(...), (array) $this->band_logos)));
    }
}
