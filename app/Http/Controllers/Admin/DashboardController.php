<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Career;
use App\Models\ContactMessage;
use App\Models\Portfolio;
use App\Models\Service;

class DashboardController extends Controller
{
    public function index()
    {
        return view('admin.dashboard', [
            'services' => Service::count(),
            'portfolios' => Portfolio::count(),
            'activeCareers' => Career::where('is_active', true)->count(),
            'unreadMessages' => ContactMessage::where('status', 'unread')->count(),
        ]);
    }
}
