<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Service;
use App\Models\Payment;

class DashboardController extends Controller
{
    public function index()
    {
        $totalServices = Service::count();
        $totalAppointments = Appointment::count();
        $pendingAppointments = Appointment::where('status', 'pending')->count();
        $totalRevenue = Payment::where('payment_status', 'paid')->sum('amount');
        
        $recentAppointments = Appointment::with('service')
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();
        
        return view('dashboard', compact(
            'totalServices', 'totalAppointments', 'pendingAppointments',
            'totalRevenue', 'recentAppointments'
        ));
    }
}