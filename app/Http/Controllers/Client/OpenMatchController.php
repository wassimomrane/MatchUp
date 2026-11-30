<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreOpenMatchRequest;
use App\Models\Booking;
use App\Models\OpenMatch;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Attributes\Controllers\Authorize;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class OpenMatchController extends Controller
{
    // Mur des matchs ouverts à la recherche de joueurs
    public function index(): View
    {
        $matches = OpenMatch::with(['booking.field.complex', 'booking.field.sport', 'booking.timeSlot', 'creator', 'participants'])
            ->whereHas('booking', function ($query) {
                $query->whereDate('booking_date', '>=', now()->toDateString())
                    ->where('status', 'confirmed');
            })
            ->latest()
            ->paginate(8);

        return view('client.matches.index', compact('matches'));
    }

    // Publier un match ouvert depuis une réservation
    public function store(StoreOpenMatchRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $booking = Booking::findOrFail($data['booking_id']);

        Gate::authorize('create', [OpenMatch::class, $booking]);

        DB::transaction(function () use ($request, $data) {
            $match = OpenMatch::create([
                ...$data,
                'creator_id' => $request->user()->id,
                'current_players' => 1, // Le créateur
            ]);

            $match->participants()->attach($request->user()->id);
        });

        return redirect()->route('client.matches.index')
            ->with('success', 'Votre annonce de match ouvert est en ligne.');
    }

    // RÈGLE MÉTIER RG-03 : Rejoindre un match ouvert
    #[Authorize('join', 'openMatch')]
    public function join(Request $request, OpenMatch $openMatch): RedirectResponse
    {
        $userId = $request->user()->id;

        if ($openMatch->participants()->where('user_id', $userId)->exists()) {
            return back()->with('warning', 'Vous participez déjà à ce match.');
        }

        if ($openMatch->current_players >= $openMatch->required_players) {
            return back()->with('error', 'Désolé, ce match est complet.');
        }

        DB::transaction(function () use ($openMatch, $userId) {
            $openMatch->participants()->attach($userId);
            $openMatch->increment('current_players');
        });

        return back()->with('success', 'Vous avez rejoint le match avec succès.');
    }

    // Quitter un match ouvert (interdit à l'organisateur, cf. OpenMatchPolicy::leave)
    #[Authorize('leave', 'openMatch')]
    public function leave(Request $request, OpenMatch $openMatch): RedirectResponse
    {
        $userId = $request->user()->id;

        if (! $openMatch->participants()->where('user_id', $userId)->exists()) {
            return back()->with('warning', "Vous n'êtes pas inscrit à ce match.");
        }

        DB::transaction(function () use ($openMatch, $userId) {
            $openMatch->participants()->detach($userId);
            $openMatch->decrement('current_players');
        });

        return back()->with('success', 'Vous avez quitté le match.');
    }
}
