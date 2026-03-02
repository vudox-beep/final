<?php

namespace App\Http\Controllers;

use App\Models\Emergency;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $activeEmergencies = Emergency::where('status', 'active')->count();
        $resolvedCases = Emergency::where('status', 'resolved')->count();
        $usersOnline = User::count(); // Simplified for now
        $incomingAlerts = Emergency::where('status', 'active')->latest()->take(5)->get();
        
        $recentReports = Emergency::with('user')
            ->latest()
            ->take(10)
            ->get();

        return view('dashboard', compact(
            'activeEmergencies',
            'resolvedCases',
            'usersOnline',
            'incomingAlerts',
            'recentReports'
        ));
    }

    public function live()
    {
        return view('live-emergency');
    }

    public function tracking()
    {
        return view('tracking');
    }
    
    public function details(Emergency $emergency)
    {
        return view('details', compact('emergency'));
    }
}
