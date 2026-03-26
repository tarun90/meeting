<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Session;
use Illuminate\Http\Request;

class AdminSessionController extends Controller
{
    public function index()
    {
        $sessions = Session::orderBy('day')->orderBy('time_start')->paginate(20);
        return view('admin.sessions.index', compact('sessions'));
    }

    public function create()
    {
        $session = new Session();
        return view('admin.sessions.form', compact('session'));
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        Session::create($data);
        return redirect()->route('admin.sessions')->with('success', 'Session created successfully.');
    }

    public function edit(Session $session)
    {
        return view('admin.sessions.form', compact('session'));
    }

    public function update(Request $request, Session $session)
    {
        $data = $this->validated($request);
        $session->update($data);
        return redirect()->route('admin.sessions')->with('success', 'Session updated successfully.');
    }

    public function destroy(Session $session)
    {
        $session->delete();
        return redirect()->route('admin.sessions')->with('success', 'Session deleted.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'title'      => 'required|string|max:255',
            'speaker'    => 'required|string|max:255',
            'day'        => 'required|in:may25,may26,may27,may28,may29',
            'type'       => 'required|in:keynote,panel,workshop,breakout',
            'time_start' => 'required',
            'time_end'   => 'required',
            'room'       => 'required|string|max:100',
        ]);
    }
}
