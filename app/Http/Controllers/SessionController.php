<?php

namespace App\Http\Controllers;

use App\Models\Session;
use App\Models\SessionRegistration;
use Illuminate\Http\Request;

class SessionController extends Controller
{
    public function index(Request $request)
    {
        $query = Session::query()->orderBy('time_start');

        if ($request->filled('day')) {
            $query->where('day', $request->day);
        }

        $sessions = $query->get();

        return view('sessions.index', compact('sessions'));
    }

    public function register(Request $request)
    {
        $request->validate([
            'session_id' => 'required|exists:sessions,id',
        ]);

        // Increment responses counter (optionally record user)
        Session::where('id', $request->session_id)->increment('responses');

        return redirect()->route('sessions')->with('success', 'You have registered for the session.');
    }
}
