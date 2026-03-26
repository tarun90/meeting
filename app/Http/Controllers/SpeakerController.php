<?php

namespace App\Http\Controllers;

use App\Models\Speaker;

class SpeakerController extends Controller
{
    public function index()
    {
        $speakers = Speaker::orderBy('sort_order')->get();
        return view('speakers.index', compact('speakers'));
    }
}
