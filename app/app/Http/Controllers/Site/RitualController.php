<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Ritual;
use Illuminate\View\View;

class RitualController extends Controller
{
    public function index(): View
    {
        return view('pages.rituals', [
            'rituals' => Ritual::query()->published()->ordered()->get(),
            'ritual' => null,
        ]);
    }

    public function show(string $number): View
    {
        $rituals = Ritual::query()->published()->ordered()->get();
        $ritual = $rituals->firstWhere('number', strtoupper($number));

        abort_if($ritual === null, 404);

        return view('pages.rituals', [
            'rituals' => $rituals,
            'ritual' => $ritual,
        ]);
    }
}
