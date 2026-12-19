<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Shop;
use Illuminate\View\View;

class ShopController extends Controller
{
    public function show(Shop $shop): View
    {
        abort_unless($shop->is_active, 404);

        $shop->load(['category', 'commune']);

        return view('pages.shop', [
            'shop' => $shop,
            'posts' => $shop->approvedPosts()->with(['shop.category', 'shop.commune'])->paginate(10),
        ]);
    }
}
