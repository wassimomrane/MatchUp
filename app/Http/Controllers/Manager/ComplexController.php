<?php

namespace App\Http\Controllers\Manager;

use App\Http\Controllers\Concerns\ManagesImages;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreComplexRequest;
use App\Http\Requests\UpdateComplexRequest;
use App\Models\Complex;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Attributes\Controllers\Authorize;
use Illuminate\View\View;

class ComplexController extends Controller
{
    use ManagesImages;

    #[Authorize('viewAny', Complex::class)]
    public function index(Request $request): View
    {
        $complexes = $request->user()->complexes()
            ->withCount('fields')
            ->latest()
            ->paginate(10);

        return view('manager.complexes.index', compact('complexes'));
    }

    #[Authorize('create', Complex::class)]
    public function create(): View
    {
        return view('manager.complexes.create');
    }

    #[Authorize('create', Complex::class)]
    public function store(StoreComplexRequest $request): RedirectResponse
    {
        $data = $this->withUploadedImage($request, $request->validated(), 'complexes');

        // Un nouveau complexe doit être approuvé par un administrateur avant d'être visible.
        $complex = $request->user()->complexes()->create($data + ['is_approved' => false]);

        return redirect()->route('manager.complexes.show', $complex)
            ->with('success', 'Le complexe a été créé. Il sera visible des joueurs après validation par un administrateur.');
    }

    #[Authorize('view', 'complex')]
    public function show(Complex $complex): View
    {
        $complex->load(['fields' => fn ($query) => $query->with('sport')->withCount('timeSlots')]);

        return view('manager.complexes.show', compact('complex'));
    }

    #[Authorize('update', 'complex')]
    public function edit(Complex $complex): View
    {
        return view('manager.complexes.edit', compact('complex'));
    }

    #[Authorize('update', 'complex')]
    public function update(UpdateComplexRequest $request, Complex $complex): RedirectResponse
    {
        $complex->update($this->withUploadedImage($request, $request->validated(), 'complexes', $complex));

        return redirect()->route('manager.complexes.show', $complex)
            ->with('success', 'Le complexe a été mis à jour.');
    }

    #[Authorize('delete', 'complex')]
    public function destroy(Complex $complex): RedirectResponse
    {
        if ($complex->fields()->whereHas('bookings')->exists()) {
            return back()->with('error', 'Impossible de supprimer ce complexe : des réservations sont rattachées à ses terrains.');
        }

        $complex->fields->each(fn ($field) => $this->deleteImage($field));
        $this->deleteImage($complex);
        $complex->delete();

        return redirect()->route('manager.complexes.index')
            ->with('success', 'Le complexe a été supprimé.');
    }
}
