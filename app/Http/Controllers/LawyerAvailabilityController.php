<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreLawyerAvailabilityRequest;
use App\Models\LawyerAvailability;
use App\Models\LawyerUnavailability;
use App\Services\LawyerAvailabilityService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class LawyerAvailabilityController extends Controller
{
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('lawyer.availabilities.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreLawyerAvailabilityRequest $request)
    {
        $validated = $request->validated();

        LawyerAvailability::create([
            'lawyer_id' => Auth::id(),
            'date' => $validated['date'],
            'start_time' => $validated['start_time'],
            'end_time' => $validated['end_time'],
            'is_booked' => false,
        ]);

        return redirect()->route('lawyer.dashboard')->with('success', 'Nouveau créneau de disponibilité ajouté avec succès.');
    }

    /**
     * Show form to create unavailability period
     */
    public function createUnavailability()
    {
        return view('lawyer.unavailabilities.create');
    }

    /**
     * Store unavailability period
     */
    public function storeUnavailability(Request $request)
    {
        $validated = $request->validate([
            'date' => 'required|date|after_or_equal:today',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i|after:start_time',
            'type' => 'required|in:rest,unavailable',
            'reason' => 'nullable|string|max:255',
        ]);

        LawyerUnavailability::create([
            'lawyer_id' => Auth::id(),
            'date' => $validated['date'],
            'start_time' => $validated['start_time'],
            'end_time' => $validated['end_time'],
            'type' => $validated['type'],
            'reason' => $validated['reason'],
        ]);

        return redirect()->route('lawyer.dashboard')->with('success', 'Période d\'indisponibilité ajoutée avec succès.');
    }

    /**
     * Show available slots for the next 30 days
     */
    public function showAvailableSlots(LawyerAvailabilityService $availabilityService)
    {
        $availableSlots = $availabilityService->getAvailableSlotsForPeriod(Auth::id());
        
        return view('lawyer.availabilities.slots', compact('availableSlots'));
    }

    //
}
