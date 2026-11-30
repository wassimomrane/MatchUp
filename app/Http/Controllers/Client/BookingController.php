<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreBookingRequest;
use App\Models\Booking;
use App\Models\TimeSlot;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class BookingController extends Controller
{
    // Liste des réservations du joueur connecté
    public function index()
    {
        $bookings = Booking::where('user_id', Auth::id())
            ->with(['field.complex', 'timeSlot'])
            ->orderByDesc('booking_date')
            ->paginate(10);

        return view('client.bookings.index', compact('bookings'));
    }

    // Création d'une réservation avec verrouillage anti-chevauchement
    public function store(StoreBookingRequest $request)
    {
        $timeSlot = TimeSlot::findOrFail($request->timeslot_id);

        return DB::transaction(function () use ($request, $timeSlot) {
            // RÈGLE MÉTIER RG-01 : Vérifier si le créneau est déjà pris (avec verrou FOR UPDATE)
            $existingBooking = Booking::where('field_id', $request->field_id)
                ->where('timeslot_id', $request->timeslot_id)
                ->where('booking_date', $request->booking_date)
                ->whereIn('status', ['confirmed', 'pending'])
                ->lockForUpdate()
                ->first();

            if ($existingBooking) {
                return back()->withErrors(['timeslot_id' => 'Désolé, ce créneau horaire vient d\'être réservé par un autre utilisateur.']);
            }

            // Enregistrement de la réservation
            $booking = Booking::create([
                'user_id' => Auth::id(),
                'field_id' => $request->field_id,
                'timeslot_id' => $request->timeslot_id,
                'booking_date' => $request->booking_date,
                'total_amount' => $timeSlot->price,
                'status' => 'confirmed',
                'payment_type' => $request->payment_type,
                'payment_status' => $request->payment_type === 'online' ? 'paid' : 'unpaid',
            ]);

            return redirect()->route('client.bookings.index')
                ->with('success', 'Votre réservation a été validée avec succès !');
        });
    }

    // RÈGLE MÉTIER RG-02 : Annulation autorisée si au moins 2h avant le début
    public function cancel(Booking $booking)
    {
        if ($booking->user_id !== Auth::id()) {
            abort(403);
        }

        if ($booking->status === 'cancelled') {
            return back()->with('error', 'Cette réservation est déjà annulée.');
        }

        $bookingDateTime = Carbon::parse($booking->booking_date->format('Y-m-d') . ' ' . $booking->timeSlot->start_time);

        // Vérification du délai de 2h
        if (Carbon::now()->diffInHours($bookingDateTime, false) < 2) {
            return back()->with('error', 'Annulation impossible : le délai minimum de 2 heures avant le match est dépassé.');
        }

        $booking->update([
            'status' => 'cancelled',
            'payment_status' => $booking->payment_status === 'paid' ? 'refunded' : 'unpaid',
        ]);

        return back()->with('success', 'Votre réservation a été annulée avec succès.');
    }
}