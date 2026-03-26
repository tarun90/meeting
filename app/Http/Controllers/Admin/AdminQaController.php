<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\QaResponse;

class AdminQaController extends Controller
{
    public function index()
    {
        $responses = QaResponse::latest()->paginate(30);

        $stats = [
            'total'      => QaResponse::count(),
            'correct'    => QaResponse::where('correct', true)->count(),
            'unique'     => QaResponse::distinct('email')->count('email'),
        ];

        return view('admin.qa.index', compact('responses', 'stats'));
    }
}
