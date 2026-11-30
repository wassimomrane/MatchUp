<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Complex;
use App\Models\Field;
use App\Models\Sport;
use App\Models\Booking;
use Illuminate\Http\Request;
use Carbon\Carbon;

class ComplexController extends Controller
{
    // Catalogue des complexes avec filtres
    public function index(Request $request)
    {
        $query = Complex::where('is_approved', true)->with('fields.sport');

        if ($request->filled('city')) {
            $query->where('city', 'like', '%' . $request->city . '%');
        }

        if ($request->filled('sport_id')) {
            $query->whereHas('fields', function ($q) use ($request) {
                $q->where('sport_id', $request->sport_id);
            });
        }

        $complexes = $query->paginate(6);
        $sports = Sport::all();

        return view('client.complexes.index', compact('complexes', 'sports'));
    }

    // Fiche d'un terrain avec sélection de la date et calcul des créneaux libres
    public function showField(Field $field, Request $request)
    {
        $selectedDate = $request->input('date', Carbon::today()->toDateString());
        $carbonDate = Carbon::parse($selectedDate);
        
        // 1 (Lundi) à 7 (Dimanche) pour correspondre à notre modèle TimeSlot
        $dayOfWeek = $carbonDate->dayOfWeekIso; 

        // Récupérer les créneaux paramétrés pour ce jour de semaine
        $timeSlots = $field->timeSlots()
            ->where('day_of_week', $dayOfWeek)
            ->orderBy('start_time')
            ->get();

        // Récupérer les IDs des créneaux déjà réservés et confirmés pour cette date
        $bookedSlotIds = Booking::where('field_id', $field->id)
            ->where('booking_date', $selectedDate)
            ->whereIn('status', ['confirmed', 'pending'])
            ->pluck('timeslot_id')
            ->toArray();

        return view('client.complexes.field_show', compact('field', 'timeSlots', 'selectedDate', 'bookedSlotIds'));
    }
}