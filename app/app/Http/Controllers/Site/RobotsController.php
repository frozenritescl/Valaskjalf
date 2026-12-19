<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use Illuminate\Http\Response;

/** Served by Laravel (not a static file) so non-production hosts are never indexed. */
class RobotsController extends Controller
{
    public function __invoke(): Response
    {
        $body = app()->isProduction()
            ? "User-agent: *\nDisallow: /admin\nDisallow: /tienda\nDisallow: /livewire\n\nSitemap: ".route('sitemap')."\n"
            : "User-agent: *\nDisallow: /\n";

        return response($body)->header('Content-Type', 'text/plain; charset=UTF-8');
    }
}
