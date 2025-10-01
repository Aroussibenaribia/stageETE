<?php

namespace App\Services;

use App\Models\LawyerAvailability;
use App\Models\LawyerUnavailability;
use App\Models\Appointment;
use Carbon\Carbon;
use Illuminate\Support\Collection;

class LawyerAvailabilityService
{
    // Default working hours: 9:00-16:00 with rest 12:00-13:00
    const DEFAULT_START_TIME = '09:00';
    const DEFAULT_END_TIME = '16:00';
    const DEFAULT_REST_START = '12:00';
    const DEFAULT_REST_END = '13:00';
    const SLOT_DURATION = 60; // 1 hour slots

    /**
     * Generate default availability slots for a lawyer on a given date
     */
    public function generateDefaultAvailability(int $lawyerId, Carbon $date): Collection
    {
        // Don't generate for weekends
        if ($date->isWeekend()) {
            return collect();
        }

        $slots = collect();
        
        // Morning slots: 9:00-12:00
        $currentTime = Carbon::parse(self::DEFAULT_START_TIME);
        $restStart = Carbon::parse(self::DEFAULT_REST_START);
        
        while ($currentTime->lt($restStart)) {
            $endTime = $currentTime->copy()->addMinutes(self::SLOT_DURATION);
            
            $slots->push([
                'lawyer_id' => $lawyerId,
                'date' => $date->toDateString(),
                'start_time' => $currentTime->format('H:i:s'),
                'end_time' => $endTime->format('H:i:s'),
                'is_booked' => false,
            ]);
            
            $currentTime = $endTime;
        }
        
        // Afternoon slots: 13:00-16:00
        $currentTime = Carbon::parse(self::DEFAULT_REST_END);
        $endOfDay = Carbon::parse(self::DEFAULT_END_TIME);
        
        while ($currentTime->lt($endOfDay)) {
            $endTime = $currentTime->copy()->addMinutes(self::SLOT_DURATION);
            
            $slots->push([
                'lawyer_id' => $lawyerId,
                'date' => $date->toDateString(),
                'start_time' => $currentTime->format('H:i:s'),
                'end_time' => $endTime->format('H:i:s'),
                'is_booked' => false,
            ]);
            
            $currentTime = $endTime;
        }
        
        return $slots;
    }

    /**
     * Get available slots for a lawyer on a specific date
     */
    public function getAvailableSlots(int $lawyerId, Carbon $date): Collection
    {
        // Get existing availability slots
        $existingSlots = LawyerAvailability::where('lawyer_id', $lawyerId)
            ->where('date', $date->toDateString())
            ->get();

        // If no slots exist, generate default ones
        if ($existingSlots->isEmpty()) {
            $defaultSlots = $this->generateDefaultAvailability($lawyerId, $date);
            
            // Create the slots in database
            foreach ($defaultSlots as $slot) {
                LawyerAvailability::create($slot);
            }
            
            $existingSlots = LawyerAvailability::where('lawyer_id', $lawyerId)
                ->where('date', $date->toDateString())
                ->get();
        }

        // Get unavailability periods for this date
        $unavailabilities = LawyerUnavailability::where('lawyer_id', $lawyerId)
            ->where('date', $date->toDateString())
            ->get();

        // Get booked appointments for this date
        $bookedSlots = Appointment::where('lawyer_id', $lawyerId)
            ->whereHas('availability', function ($query) use ($date) {
                $query->where('date', $date->toDateString());
            })
            ->with('availability')
            ->get();

        // Filter out unavailable and booked slots
        $availableSlots = $existingSlots->filter(function ($slot) use ($unavailabilities, $bookedSlots) {
            // Check if slot conflicts with unavailability periods
            foreach ($unavailabilities as $unavailability) {
                if ($this->timesOverlap(
                    $slot->start_time, 
                    $slot->end_time, 
                    $unavailability->start_time, 
                    $unavailability->end_time
                )) {
                    return false;
                }
            }

            // Check if slot is already booked
            foreach ($bookedSlots as $appointment) {
                if ($appointment->availability_id === $slot->id) {
                    return false;
                }
            }

            return true;
        });

        return $availableSlots;
    }

    /**
     * Check if two time periods overlap
     */
    private function timesOverlap(string $start1, string $end1, string $start2, string $end2): bool
    {
        $start1 = Carbon::parse($start1);
        $end1 = Carbon::parse($end1);
        $start2 = Carbon::parse($start2);
        $end2 = Carbon::parse($end2);

        return $start1->lt($end2) && $start2->lt($end1);
    }

    /**
     * Get all available slots for a lawyer for the next 30 days
     */
    public function getAvailableSlotsForPeriod(int $lawyerId, int $days = 30): Collection
    {
        $availableSlots = collect();
        $startDate = Carbon::today();

        for ($i = 0; $i < $days; $i++) {
            $date = $startDate->copy()->addDays($i);
            $daySlots = $this->getAvailableSlots($lawyerId, $date);
            $availableSlots = $availableSlots->merge($daySlots);
        }

        return $availableSlots;
    }
}
