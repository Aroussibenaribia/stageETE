<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Appointment;
use App\Models\LawyerAvailability;

class LawyerDashboardController extends Controller
{
    public function index()
    {
        $lawyer = Auth::user();

        $upcomingAppointments = Appointment::where('lawyer_id', $lawyer->id)
            ->whereHas('availability', function ($query) {
                $query->where('date', '>=', now()->toDateString());
            })
            ->with('availability') // Eager load availability details
            ->orderBy(LawyerAvailability::select('date')->whereColumn('lawyer_availabilities.id', 'appointments.availability_id'))
            ->orderBy(LawyerAvailability::select('start_time')->whereColumn('lawyer_availabilities.id', 'appointments.availability_id'))
            ->get();

        $availabilities = LawyerAvailability::where('lawyer_id', $lawyer->id)
            ->where('date', '>=', now()->toDateString())
            ->orderBy('date')
            ->orderBy('start_time')
            ->get();

        return view('lawyer.dashboard', compact('upcomingAppointments', 'availabilities'));
    }

    public function updatePrice(Request $request)
    {
        $request->validate([
            'price' => 'required|numeric|min:0|max:9999.99'
        ]);

        $lawyer = Auth::user();
        
        // Store price in cents to avoid floating point issues
        $lawyer->update([
            'price' => (int)($request->price * 100)
        ]);

        return back()->with('success', 'Prix mis à jour avec succès !');
    }
}
