<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\OpenMatch;
use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OpenMatchController extends Controller
{
    // Mur des matchs ouverts à la recherche de joueurs
    public function index()
    {
        $matches = OpenMatch::with(['booking.field.complex', 'creator', 'participants'])
            ->whereHas('booking', function ($q) {
                $q->where('booking_date', '>=', now()->toDateString())
                  ->where('status', 'confirmed');
            })
            ->latest()
            ->paginate(8);

        return view('client.matches.index', compact('matches'));
    }

    // Publier un match ouvert depuis une réservation
    public function store(Request $request)
    {
        $request->validate([
            'booking_id' => 'required|exists:bookings,id',
            'title' => 'required|string|max:150',
            'required_players' => 'required|integer|min:2|max:20',
            'level' => 'required|in:beginner,intermediate,advanced,all',
            'description' => 'nullable|string',
        ]);

        $booking = Booking::findOrFail($request->booking_id);

        if ($booking->user_id !== Auth::id()) {
            abort(403);
        }

        $match = OpenMatch::create([
            'booking_id' => $booking->id,
            'creator_id' => Auth::id(),
            'title' => $request->title,
            'required_players' => $request->required_players,
            'current_players' => 1, // Le créateur
            'level' => $request->level,
            'description' => $request->description,
        ]);

        // Inscrire le créateur dans la table pivot
        $match->participants()->attach(Auth::id());

        return redirect()->route('client.matches.index')
            ->with('success', 'Votre annonce de match ouvert est en ligne !');
    }

    // RÈGLE MÉTIER RG-03 : Rejoindre un match ouvert
    public function join(OpenMatch $openMatch)
    {
        $userId = Auth::id();

        if ($openMatch->participants()->where('user_id', $userId)->exists()) {
            return back()->with('error', 'Vous participez déjà à ce match.');
        }

        if ($openMatch->current_players >= $openMatch->required_players) {
            return back()->with('error', 'Désolé, ce match est complet !');
        }

        $openMatch->participants()->attach($userId);
        $openMatch->increment('current_players');

        return back()->with('success', 'Vous avez rejoint le match avec succès !');
    }

    // Quitter un match ouvert
    public function leave(OpenMatch $openMatch)
    {
        $userId = Auth::id();

        if ($openMatch->creator_id === $userId) {
            return back()->with('error', 'En tant qu\'organisateur, vous ne pouvez pas quitter le match.');
        }

        if (!$openMatch->participants()->where('user_id', $userId)->exists()) {
            return back()->with('error', 'Vous n\'êtes pas inscrit à ce match.');
        }

        $openMatch->participants()->detach($userId);
        $openMatch->decrement('current_players');

        return back()->with('success', 'Vous avez quitté le match.');
    }
}