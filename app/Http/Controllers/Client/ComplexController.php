<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Complex;
use App\Models\Field;
use App\Models\Sport;
use Illuminate\Http\Request;

class ComplexController extends Controller
{
    public function index(Request $request)
    {
        $query = Complex::with(['fields.sport'])
            ->where('is_approved', true);

        // 1. Filtre recherche texte (nom, ville ou adresse) - insensible à la casse (PostgreSQL ILIKE)
        $search = trim((string) ($request->input('search') ?? $request->input('city') ?? ''));
        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'ILIKE', "%{$search}%")
                  ->orWhere('city', 'ILIKE', "%{$search}%")
                  ->orWhere('address', 'ILIKE', "%{$search}%");
            });
        }

        // 2. Filtre par sport (uniquement si un sport valide est sélectionné)
        $sportId = $request->input('sport') ?: $request->input('sport_id');
        if (!empty($sportId)) {
            $query->whereHas('fields', function ($q) use ($sportId) {
                $q->where('sport_id', $sportId)
                  ->where('is_active', true);
            });
        }

        $complexes = $query->latest()->paginate(9)->withQueryString();
        $sports = Sport::orderBy('name')->get();

        return view('client.complexes.index', compact('complexes', 'sports'));
    }

    public function show(Complex $complex)
    {
        abort_unless($complex->is_approved, 404);

        $complex->load(['fields' => function ($query) {
            $query->where('is_active', true)->with('sport');
        }]);

        return view('client.complexes.show', compact('complex'));
    }

    public function showField(Field $field)
    {
        abort_unless($field->is_active && $field->complex?->is_approved, 404);

        $field->load(['complex', 'sport', 'timeSlots']);

        return view('client.complexes.field_show', compact('field'));
    }
}