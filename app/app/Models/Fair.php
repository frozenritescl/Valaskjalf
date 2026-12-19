<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

#[Fillable(['date', 'name', 'venue', 'description', 'is_published'])]
class Fair extends Model
{
    use SoftDeletes;

    protected function casts(): array
    {
        return [
            'date' => 'date',
            'is_published' => 'boolean',
        ];
    }

    public function scopeUpcoming(Builder $query): void
    {
        $query->where('is_published', true)
            ->whereDate('date', '>=', now()->toDateString())
            ->orderBy('date');
    }

    /** e.g. "SÁBADO 19 DE DICIEMBRE" */
    public function dateLabel(): string
    {
        return Str::upper($this->date->locale('es')->translatedFormat('l j \d\e F'));
    }
}
