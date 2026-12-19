<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Concert;
use App\Models\Post;
use App\Models\Ritual;
use App\Models\Shop;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        $rituals = Ritual::query()->published()->ordered()->get();

        return view('pages.home', [
            'rituals' => $rituals,
            'latestRitual' => $rituals->last(),
            'featuredShops' => Shop::query()->featured()->with(['category', 'commune'])->get(),
            'upcoming' => Concert::query()->upcoming()->limit(4)->get(),
            'upcomingCount' => Concert::query()->upcoming()->count(),
            'posts' => Post::query()->visible()->with(['shop.category', 'shop.commune'])->limit(3)->get(),
        ]);
    }
}
