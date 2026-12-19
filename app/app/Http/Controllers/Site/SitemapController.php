<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Concert;
use App\Models\Ritual;
use App\Models\Shop;
use Illuminate\Http\Response;

class SitemapController extends Controller
{
    public function __invoke(): Response
    {
        $urls = collect([
            ['loc' => route('home'), 'priority' => '1.0'],
            ['loc' => route('rituales.index'), 'priority' => '0.8'],
            ['loc' => route('conciertos.index'), 'priority' => '0.9'],
            ['loc' => route('comunidad'), 'priority' => '0.8'],
            ['loc' => route('muro'), 'priority' => '0.7'],
            ['loc' => route('ferias'), 'priority' => '0.6'],
            ['loc' => route('sumate'), 'priority' => '0.5'],
        ]);

        Ritual::query()->published()->ordered()->get(['number', 'updated_at'])
            ->each(fn (Ritual $r) => $urls->push(['loc' => route('rituales.show', $r->slug()), 'lastmod' => $r->updated_at, 'priority' => '0.7']));

        Concert::query()->upcoming()->get(['slug', 'updated_at'])
            ->each(fn (Concert $c) => $urls->push(['loc' => route('conciertos.show', $c), 'lastmod' => $c->updated_at, 'priority' => '0.6']));

        Shop::query()->active()->get(['slug', 'updated_at'])
            ->each(fn (Shop $s) => $urls->push(['loc' => route('tiendas.show', $s), 'lastmod' => $s->updated_at, 'priority' => '0.5']));

        return response()
            ->view('sitemap', ['urls' => $urls])
            ->header('Content-Type', 'application/xml; charset=UTF-8');
    }
}
