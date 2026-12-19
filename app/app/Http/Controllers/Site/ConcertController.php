<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Concert;
use App\Support\ConcertCalendar;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ConcertController extends Controller
{
    public function index(Request $request): View
    {
        $upcoming = Concert::query()->upcoming();

        // Filter options come from the upcoming dates themselves, so they never offer an empty result.
        $months = (clone $upcoming)->reorder()->pluck('date')
            ->map(fn ($date) => $date->format('Y-m'))->unique()->sort()->values()
            ->mapWithKeys(fn (string $ym) => [$ym => Str::ucfirst(Carbon::createFromFormat('!Y-m', $ym)->locale('es')->translatedFormat('F Y'))]);
        $cities = (clone $upcoming)->reorder()->whereNotNull('city')->where('city', '!=', '')
            ->distinct()->orderBy('city')->pluck('city');

        $month = $months->has($request->query('mes')) ? (string) $request->query('mes') : null;
        $city = $cities->contains($request->query('ciudad')) ? (string) $request->query('ciudad') : null;

        $concerts = (clone $upcoming)
            ->when($month, fn ($q) => $q->whereBetween('date', [
                Carbon::createFromFormat('!Y-m', $month)->startOfMonth()->toDateString(),
                Carbon::createFromFormat('!Y-m', $month)->endOfMonth()->toDateString(),
            ]))
            ->when($city, fn ($q) => $q->where('city', $city))
            ->paginate(25)
            ->withQueryString();

        return view('pages.concerts', [
            'concerts' => $concerts,
            'total' => (clone $upcoming)->count(),
            'lastDate' => (clone $upcoming)->reorder('date', 'desc')->value('date'),
            'months' => $months,
            'cities' => $cities,
            'month' => $month,
            'city' => $city,
        ]);
    }

    /** Past concerts stay reachable by URL (shared links) but are flagged as already played. */
    public function show(Concert $concert): View
    {
        abort_unless($concert->is_published, 404);

        return view('pages.concert', [
            'concert' => $concert,
            'isPast' => $concert->date->lt(today()),
        ]);
    }

    public function calendar(Concert $concert): Response
    {
        abort_unless($concert->is_published, 404);

        return response(ConcertCalendar::ics($concert), 200, [
            'Content-Type' => 'text/calendar; charset=utf-8',
            'Content-Disposition' => 'attachment; filename="'.$concert->slug.'.ics"',
        ]);
    }
}
