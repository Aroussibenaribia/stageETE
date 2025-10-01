<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\LawyerAvailability;
use App\Http\Requests\StoreAppointmentRequest;
use App\Models\Appointment;
use App\Services\LawyerAvailabilityService;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class AppointmentController extends Controller
{
    public function index(LawyerAvailabilityService $availabilityService)
    {
        // For simplicity, we'll just get the first lawyer.
        // In a real app, you might have a page to select a lawyer.
        $lawyer = User::where('role', 'avocat')->firstOrFail();

        // Get available slots for the next 30 days using the service
        $availableSlots = $availabilityService->getAvailableSlotsForPeriod($lawyer->id, 30);
        
        // Group slots by date for better display
        $availabilitiesByDate = $availableSlots->groupBy(function ($slot) {
            return Carbon::parse($slot->date)->format('Y-m-d');
        });

        return view('appointments.index', compact('lawyer', 'availabilitiesByDate'));
    }

    public function create(LawyerAvailability $availability)
    {
        // You might want to add a check here to ensure the slot is not already booked
        if ($availability->is_booked) {
            // Redirect back with an error message
            return redirect()->route('appointments.index')->with('error', 'Ce créneau n\'est plus disponible.');
        }

        return view('appointments.create', compact('availability'));
    }

    public function store(StoreAppointmentRequest $request)
    {
        $validated = $request->validated();

        $appointment = DB::transaction(function () use ($validated) {
            $availability = LawyerAvailability::findOrFail($validated['availability_id']);

            // Mark the availability as booked
            $availability->is_booked = true;
            $availability->save();

            // Create the appointment
            $appointmentData = [
                'lawyer_id' => $availability->lawyer_id,
                'availability_id' => $availability->id,
                'status' => 'confirmé',
            ];

            // If user is authenticated, use their ID, otherwise use guest info
            if (auth()->check()) {
                $appointmentData['user_id'] = auth()->id();
            } else {
                $appointmentData['guest_name'] = $validated['guest_name'];
                $appointmentData['guest_email'] = $validated['guest_email'];
                $appointmentData['guest_phone'] = $validated['guest_phone'];
            }

            return Appointment::create($appointmentData);
        });

        // Redirect to a success page with appointment details
        return redirect()->route('appointments.show', $appointment)->with('success', 'Votre rendez-vous a été confirmé avec succès !');
    }

    public function show(Appointment $appointment)
    {
        // Eager load the payment relationship to avoid N+1 queries
        $appointment->load('payment');
        
        // Also load the lawyer and availability relationships
        $appointment->load(['lawyer', 'availability']);
        
        return view('appointments.show', compact('appointment'));
    }
    //
}
