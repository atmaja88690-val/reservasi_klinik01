<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\Service;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $totalAppointments = Appointment::count();
        $todayAppointments = Appointment::whereDate('date', today())->count();
        $totalUsers        = User::count();
        $totalServices     = Service::count();
        $recentAppointments = Appointment::with('service')
            ->latest()
            ->limit(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalAppointments',
            'todayAppointments',
            'totalUsers',
            'totalServices',
            'recentAppointments'
        ));
    }
}
