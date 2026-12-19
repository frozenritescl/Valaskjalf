<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Fair;
use Illuminate\View\View;

class FairController extends Controller
{
    public function __invoke(): View
    {
        return view('pages.fairs', [
            'fairs' => Fair::query()->upcoming()->get(),
        ]);
    }
}
