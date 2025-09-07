<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;
use Illuminate\Support\Facades\Auth;
use App\Models\Appointment;
use App\Models\User;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();

        if ($user->role === 'admin') {
            $stats = [
                'total_appointments' => Appointment::count(),
                'pending_appointments' => Appointment::where('status', 'pending')->count(),
                'confirmed_appointments' => Appointment::where('status', 'confirmed')->count(),
                'cancelled_appointments' => Appointment::where('status', 'cancelled')->count(),
                'total_customers' => User::whereHas('roles', function ($query) { $query->where('name', 'customer'); })->count(),
                'total_staff' => User::whereHas('roles', function ($query) { $query->where('name', 'staff'); })->count(),
            ];
            $recent_appointments = Appointment::with(['customer', 'staff'])
                ->orderByDesc('appointment_date')
                ->orderByDesc('start_time')
                ->limit(5)
                ->get();
            return Inertia::render('Admin/Dashboard', [
                'stats' => $stats,
                'recent_appointments' => $recent_appointments,
            ]);
        } elseif ($user->role === 'staff') {
            $today_appointments = Appointment::with(['customer'])
                ->where('staff_id', $user->id)
                ->whereDate('appointment_date', now()->toDateString())
                ->orderBy('start_time')
                ->get();
            $upcoming_appointments = Appointment::with(['customer'])
                ->where('staff_id', $user->id)
                ->where('appointment_date', '>', now()->toDateString())
                ->orderBy('appointment_date')
                ->orderBy('start_time')
                ->limit(10)
                ->get();
            return Inertia::render('Staff/Dashboard', [
                'today_appointments' => $today_appointments,
                'upcoming_appointments' => $upcoming_appointments,
            ]);
        } elseif ($user->role === 'customer') {
            $appointments = Appointment::with(['staff'])
                ->where('customer_id', $user->id)
                ->orderByDesc('appointment_date')
                ->orderByDesc('start_time')
                ->get();
            return Inertia::render('Customer/Dashboard', [
                'appointments' => $appointments,
            ]);
        }

        return redirect('/'); // Fallback for undefined roles
    }
}
