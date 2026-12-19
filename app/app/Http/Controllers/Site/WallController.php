<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Post;
use Illuminate\View\View;

class WallController extends Controller
{
    public function __invoke(): View
    {
        return view('pages.wall', [
            'posts' => Post::query()->visible()->with(['shop.category', 'shop.commune'])->paginate(12),
        ]);
    }
}
