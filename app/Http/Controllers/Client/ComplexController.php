<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Complex;
use App\Models\Field;
use App\Models\Sport;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Routing\Attributes\Controllers\Authorize;
use Illuminate\View\View;

class ComplexController extends Controller
{
    // Catalogue des complexes avec filtres
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'city' => ['nullable', 'string', 'max:100'],
            'sport_id' => ['nullable', 'integer', 'exists:sports,id'],
        ]);

        $activeFields = fn ($query) => $query->where('is_active', true)->with('sport');

        $complexes = Complex::where('is_approved', true)
            ->with(['fields' => $activeFields])
            ->when($filters['city'] ?? null, fn ($query, $city) => $query->where('city', 'like', '%'.$city.'%'))
            ->when($filters['sport_id'] ?? null, fn ($query, $sportId) => $query->whereHas(
                'fields',
                fn ($q) => $q->where('sport_id', $sportId)->where('is_active', true)
            ))
            ->orderBy('name')
            ->paginate(6)
            ->withQueryString();

        $sports = Sport::orderBy('name')->get();

        return view('client.complexes.index', compact('complexes', 'sports'));
    }

    // Fiche d'un complexe avec ses terrains actifs
    #[Authorize('view', 'complex')]
    public function show(Complex $complex): View
    {
        $complex->load(['fields' => fn ($query) => $query->where('is_active', true)->with('sport')->orderBy('name')]);

        return view('client.complexes.show', compact('complex'));
    }

    // Fiche d'un terrain avec sélection de la date et calcul des créneaux libres
    #[Authorize('view', 'field')]
    public function showField(Request $request, Field $field): View
    {
        $validated = $request->validate([
            'date' => ['nullable', 'date_format:Y-m-d', 'after_or_equal:today'],
        ]);

        $selectedDate = $validated['date'] ?? Carbon::today()->toDateString();

        // 1 (Lundi) à 7 (Dimanche) pour correspondre au modèle TimeSlot
        $dayOfWeek = Carbon::parse($selectedDate)->dayOfWeekIso;

        $field->load(['complex', 'sport']);

        $timeSlots = $field->timeSlots()
            ->where('day_of_week', $dayOfWeek)
            ->orderBy('start_time')
            ->get();

        // Créneaux déjà réservés pour cette date
        $bookedSlotIds = Booking::where('field_id', $field->id)
            ->whereDate('booking_date', $selectedDate)
            ->whereIn('status', ['confirmed', 'pending'])
            ->pluck('timeslot_id')
            ->all();

        return view('client.complexes.field_show', compact('field', 'timeSlots', 'selectedDate', 'bookedSlotIds'));
    }
}
