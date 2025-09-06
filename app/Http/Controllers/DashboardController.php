<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Availability;
use App\Models\Holiday;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        if ($user->isAdmin()) {
            return $this->adminDashboard();
        } elseif ($user->isStaff()) {
            return $this->staffDashboard();
        } else {
            return $this->customerDashboard();
        }
    }

    private function adminDashboard()
    {
        $stats = [
            'total_appointments' => Appointment::count(),
            'pending_appointments' => Appointment::where('status', 'pending')->count(),
            'confirmed_appointments' => Appointment::where('status', 'confirmed')->count(),
            'cancelled_appointments' => Appointment::where('status', 'cancelled')->count(),
            'total_customers' => User::where('role_id', 3)->count(),
            'total_staff' => User::where('role_id', 2)->count(),
        ];

        $recent_appointments = Appointment::with(['customer', 'staff'])
            ->orderBy('appointment_date', 'desc')
            ->limit(10)
            ->get();

        return Inertia::render('Admin/Dashboard', [
            'stats' => $stats,
            'recent_appointments' => $recent_appointments
        ]);
    }

    private function staffDashboard()
    {
        $user = Auth::user();
        
        $today_appointments = Appointment::where('staff_id', $user->id)
            ->whereDate('appointment_date', today())
            ->orderBy('start_time')
            ->get();

        $upcoming_appointments = Appointment::where('staff_id', $user->id)
            ->where('appointment_date', '>', now())
            ->orderBy('appointment_date')
            ->limit(5)
            ->get();

        return Inertia::render('Staff/Dashboard', [
            'today_appointments' => $today_appointments,
            'upcoming_appointments' => $upcoming_appointments
        ]);
    }

    private function customerDashboard()
    {
        $user = Auth::user();
        
        $appointments = Appointment::where('customer_id', $user->id)
            ->orderBy('appointment_date', 'desc')
            ->get();

        return Inertia::render('Customer/Dashboard', [
            'appointments' => $appointments
        ]);
    }
}
