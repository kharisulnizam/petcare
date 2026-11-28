<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

class UserDashboardController extends Controller
{
    public function index(Request $request): View
    {
        $applications = $request->user()->adoptionRequests()
            ->with('animal')
            ->latest()
            ->limit(5)
            ->get();

        $counts = $request->user()->adoptionRequests()
            ->selectRaw('LOWER(status) as normalized_status, COUNT(*) as total')
            ->groupBy('normalized_status')
            ->pluck('total', 'normalized_status');

        return view('user.dashboard', compact('applications', 'counts'));
    }
}