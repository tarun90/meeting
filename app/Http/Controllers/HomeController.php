<?php

namespace App\Http\Controllers;

use App\Models\Session;
use App\Models\Speaker;

class HomeController extends Controller
{
    public function index()
    {
        $featuredSessions = Session::where('day', 'may25')
            ->orderBy('time_start')
            ->limit(4)
            ->get();

        $featuredSpeakers = Speaker::orderBy('sort_order')
            ->limit(8)
            ->get();

        return view('home.index', compact('featuredSessions', 'featuredSpeakers'));
    }
}
