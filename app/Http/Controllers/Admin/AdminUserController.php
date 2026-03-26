<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SessionRegistration;

class AdminUserController extends Controller
{
    public function index()
    {
        $registrations = SessionRegistration::with('session')
            ->latest()
            ->paginate(30);

        return view('admin.users.index', compact('registrations'));
    }
}
