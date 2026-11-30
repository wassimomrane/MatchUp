<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Concerns\ManagesImages;
use App\Http\Controllers\Controller;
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
        $status = $request->query('status');

        $complexes = Complex::with('manager')
            ->withCount('fields')
            ->when($status === 'pending', fn ($query) => $query->where('is_approved', false))
            ->when($status === 'approved', fn ($query) => $query->where('is_approved', true))
            ->orderBy('is_approved')
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.complexes.index', compact('complexes', 'status'));
    }

    #[Authorize('view', 'complex')]
    public function show(Complex $complex): View
    {
        $complex->load(['manager', 'fields.sport']);

        return view('admin.complexes.show', compact('complex'));
    }

    #[Authorize('approve', 'complex')]
    public function approve(Complex $complex): RedirectResponse
    {
        $complex->update(['is_approved' => true]);

        return back()->with('success', "Le complexe \"{$complex->name}\" est désormais visible dans le catalogue.");
    }

    #[Authorize('approve', 'complex')]
    public function revoke(Complex $complex): RedirectResponse
    {
        $complex->update(['is_approved' => false]);

        return back()->with('warning', "Le complexe \"{$complex->name}\" a été retiré du catalogue.");
    }

    #[Authorize('delete', 'complex')]
    public function destroy(Complex $complex): RedirectResponse
    {
        if ($complex->fields()->whereHas('bookings')->exists()) {
            return back()->with('error', 'Impossible de supprimer ce complexe : des réservations sont rattachées à ses terrains. Retirez-le plutôt du catalogue.');
        }

        $complex->fields->each(fn ($field) => $this->deleteImage($field));
        $this->deleteImage($complex);
        $complex->delete();

        return redirect()->route('admin.complexes.index')
            ->with('success', 'Le complexe a été supprimé.');
    }
}
