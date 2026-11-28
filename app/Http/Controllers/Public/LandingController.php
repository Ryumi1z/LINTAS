<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Topic;
use Illuminate\View\View;

class LandingController extends Controller
{
    public function index(): View
    {
        $topics = Topic::with('locations')
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('public.landing', compact('topics'));
    }
}
