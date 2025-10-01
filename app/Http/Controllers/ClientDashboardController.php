<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Appointment;
use App\Models\User;
use Carbon\Carbon;

class ClientDashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // If the user is a lawyer, redirect to the lawyer-specific dashboard.
        if ($user->role === 'avocat') {
            return redirect()->route('lawyer.dashboard');
        }

        // Fetch appointments for the client with relationships
        $allAppointments = Appointment::where('user_id', $user->id)
            ->with(['availability.lawyer', 'payment']) // Eager load relationships including payment
            ->get()
            ->sortByDesc(function ($appointment) {
                $date = Carbon::parse($appointment->availability->date)->format('Y-m-d');
                return $date . ' ' . $appointment->availability->start_time;
            });

        // Separate upcoming and past appointments
        $now = Carbon::now();
        $upcomingAppointments = $allAppointments->filter(function ($appointment) use ($now) {
            $date = Carbon::parse($appointment->availability->date)->format('Y-m-d');
            $appointmentDateTime = Carbon::parse($date . ' ' . $appointment->availability->start_time);
            return $appointmentDateTime->gt($now);
        })->take(5);

        $pastAppointments = $allAppointments->filter(function ($appointment) use ($now) {
            $date = Carbon::parse($appointment->availability->date)->format('Y-m-d');
            $appointmentDateTime = Carbon::parse($date . ' ' . $appointment->availability->start_time);
            return $appointmentDateTime->lte($now);
        })->take(5);

        // Get statistics
        $stats = [
            'total_appointments' => $allAppointments->count(),
            'upcoming_appointments' => $upcomingAppointments->count(),
            'completed_appointments' => $pastAppointments->count(),
            'next_appointment' => $upcomingAppointments->first(),
        ];

        // Get available lawyers for quick booking
        $availableLawyers = User::where('role', 'avocat')->get();

        return view('dashboard', compact('upcomingAppointments', 'pastAppointments', 'stats', 'availableLawyers'));
    }
}
