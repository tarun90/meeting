<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Speaker;
use Illuminate\Http\Request;

class AdminSpeakerController extends Controller
{
    public function index()
    {
        $speakers = Speaker::orderBy('sort_order')->get();
        return view('admin.speakers.index', compact('speakers'));
    }

    public function create()
    {
        $speaker = new Speaker();
        return view('admin.speakers.form', compact('speaker'));
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        Speaker::create($data);
        return redirect()->route('admin.speakers')->with('success', 'Speaker added successfully.');
    }

    public function edit(Speaker $speaker)
    {
        return view('admin.speakers.form', compact('speaker'));
    }

    public function update(Request $request, Speaker $speaker)
    {
        $data = $this->validated($request);
        $speaker->update($data);
        return redirect()->route('admin.speakers')->with('success', 'Speaker updated.');
    }

    public function destroy(Speaker $speaker)
    {
        $speaker->delete();
        return redirect()->route('admin.speakers')->with('success', 'Speaker removed.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'name'         => 'required|string|max:150',
            'title'        => 'required|string|max:255',
            'country'      => 'required|string|max:100',
            'country_flag' => 'nullable|string|max:10',
            'avatar_bg'    => 'nullable|string|max:80',
            'sort_order'   => 'nullable|integer',
        ]);
    }
}
