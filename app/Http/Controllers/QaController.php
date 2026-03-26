<?php

namespace App\Http\Controllers;

use App\Models\QaResponse;
use Illuminate\Http\Request;

class QaController extends Controller
{
    public function index()
    {
        return view('qa.index');
    }

    /**
     * Accept an AJAX submission from the JS Q&A module.
     * POST /qa/submit  (JSON body)
     */
    public function submit(Request $request)
    {
        $validated = $request->validate([
            'name'            => 'required|string|max:120',
            'email'           => 'required|email|max:180',
            'organisation'    => 'nullable|string|max:180',
            'question_index'  => 'required|integer|min:0',
            'selected_option' => 'required|integer|min:0',
            'correct'         => 'required|boolean',
        ]);

        QaResponse::create($validated);

        return response()->json(['status' => 'ok']);
    }
}
