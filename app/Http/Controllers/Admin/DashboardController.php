<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Session;
use App\Models\QaResponse;
use App\Models\SessionRegistration;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'participants' => QaResponse::distinct('email')->count('email') + SessionRegistration::count(),
            'responses'    => QaResponse::count(),
            'sessions'     => Session::count(),
        ];

        // Top sessions by engagement
        $maxResponses = Session::max('responses') ?: 1;
        $topSessions  = Session::orderByDesc('responses')
            ->limit(5)
            ->get()
            ->map(function ($s) use ($maxResponses) {
                $s->pct = round(($s->responses / $maxResponses) * 100);
                return $s;
            });

        // Recent registrations (join sessions)
        $recentRegistrations = SessionRegistration::select(
                'session_registrations.*',
                'sessions.title as session_title'
            )
            ->join('sessions', 'sessions.id', '=', 'session_registrations.session_id')
            ->orderByDesc('session_registrations.created_at')
            ->limit(6)
            ->get();

        return view('admin.dashboard', compact('stats', 'topSessions', 'recentRegistrations'));
    }
}
