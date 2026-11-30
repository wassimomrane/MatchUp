<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreBookingRequest;
use App\Models\Booking;
use App\Models\TimeSlot;
use Carbon\Carbon;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Attributes\Controllers\Authorize;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class BookingController extends Controller
{
    // Liste des réservations du joueur connecté
    #[Authorize('viewAny', Booking::class)]
    public function index(Request $request): View
    {
        $bookings = $request->user()->bookings()
            ->with(['field.complex', 'field.sport', 'timeSlot', 'openMatch'])
            ->orderByDesc('booking_date')
            ->paginate(10);

        return view('client.bookings.index', compact('bookings'));
    }

    // Création d'une réservation avec verrouillage anti-chevauchement
    #[Authorize('create', Booking::class)]
    public function store(StoreBookingRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $timeSlot = TimeSlot::findOrFail($data['timeslot_id']);
        $slotTaken = ['timeslot_id' => "Désolé, ce créneau horaire vient d'être réservé par un autre utilisateur."];

        try {
            return DB::transaction(function () use ($request, $data, $timeSlot, $slotTaken) {
                // RÈGLE MÉTIER RG-01 : Vérifier si le créneau est déjà pris (avec verrou FOR UPDATE)
                $alreadyBooked = Booking::where('field_id', $data['field_id'])
                    ->where('timeslot_id', $data['timeslot_id'])
                    ->whereDate('booking_date', $data['booking_date'])
                    ->whereIn('status', ['confirmed', 'pending'])
                    ->lockForUpdate()
                    ->exists();

                if ($alreadyBooked) {
                    return back()->withErrors($slotTaken);
                }

                $request->user()->bookings()->create([
                    ...$data,
                    'total_amount' => $timeSlot->price,
                    'status' => 'confirmed',
                    'payment_status' => $data['payment_type'] === 'online' ? 'paid' : 'unpaid',
                ]);

                return redirect()->route('client.bookings.index')
                    ->with('success', 'Votre réservation a été validée avec succès.');
            });
        } catch (UniqueConstraintViolationException) {
            // Une requête concurrente a réservé le créneau entre la vérification et l'insertion :
            // l'index unique partiel (réservations actives) a rejeté le doublon.
            return back()->withErrors($slotTaken);
        }
    }

    // RÈGLE MÉTIER RG-02 : Annulation autorisée si au moins 2h avant le début
    #[Authorize('delete', 'booking')]
    public function destroy(Booking $booking): RedirectResponse
    {
        if ($booking->status === 'cancelled') {
            return back()->with('warning', 'Cette réservation est déjà annulée.');
        }

        $startsAt = Carbon::parse($booking->booking_date->format('Y-m-d').' '.$booking->timeSlot->start_time);

        if (Carbon::now()->diffInHours($startsAt, false) < 2) {
            return back()->with('error', 'Annulation impossible : le délai minimum de 2 heures avant le match est dépassé.');
        }

        $booking->update([
            'status' => 'cancelled',
            'payment_status' => $booking->payment_status === 'paid' ? 'refunded' : 'unpaid',
        ]);

        return back()->with('success', 'Votre réservation a été annulée avec succès.');
    }
}
