<?php

namespace App\Http\Controllers\Manager;

use App\Http\Controllers\Concerns\ManagesImages;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreFieldRequest;
use App\Http\Requests\UpdateFieldRequest;
use App\Models\Complex;
use App\Models\Field;
use App\Models\Sport;
use Illuminate\Http\RedirectResponse;
use Illuminate\Routing\Attributes\Controllers\Authorize;
use Illuminate\View\View;

/**
 * Ressource imbriquée "shallow" : index/create/store sous /complexes/{complex}/fields,
 * show/edit/update/destroy sous /fields/{field}.
 */
class FieldController extends Controller
{
    use ManagesImages;

    #[Authorize('update', 'complex')]
    public function index(Complex $complex): View
    {
        $fields = $complex->fields()->with('sport')->withCount('timeSlots')->orderBy('name')->paginate(10);

        return view('manager.fields.index', compact('complex', 'fields'));
    }

    #[Authorize('create', [Field::class, 'complex'])]
    public function create(Complex $complex): View
    {
        $sports = Sport::orderBy('name')->get();

        return view('manager.fields.create', compact('complex', 'sports'));
    }

    #[Authorize('create', [Field::class, 'complex'])]
    public function store(StoreFieldRequest $request, Complex $complex): RedirectResponse
    {
        $field = $complex->fields()->create(
            $this->withUploadedImage($request, $request->validated(), 'fields')
        );

        return redirect()->route('manager.fields.show', $field)
            ->with('success', 'Le terrain a été ajouté au complexe.');
    }

    #[Authorize('update', 'field')]
    public function show(Field $field): View
    {
        $field->load(['complex', 'sport', 'timeSlots' => fn ($query) => $query->orderBy('day_of_week')->orderBy('start_time')]);

        return view('manager.fields.show', compact('field'));
    }

    #[Authorize('update', 'field')]
    public function edit(Field $field): View
    {
        $field->load('complex');
        $sports = Sport::orderBy('name')->get();

        return view('manager.fields.edit', compact('field', 'sports'));
    }

    #[Authorize('update', 'field')]
    public function update(UpdateFieldRequest $request, Field $field): RedirectResponse
    {
        $field->update($this->withUploadedImage($request, $request->validated(), 'fields', $field));

        return redirect()->route('manager.fields.show', $field)
            ->with('success', 'Le terrain a été mis à jour.');
    }

    #[Authorize('delete', 'field')]
    public function destroy(Field $field): RedirectResponse
    {
        if ($field->bookings()->exists()) {
            return back()->with('warning', 'Ce terrain a des réservations : désactivez-le plutôt que de le supprimer.');
        }

        $complex = $field->complex;
        $this->deleteImage($field);
        $field->delete();

        return redirect()->route('manager.complexes.show', $complex)
            ->with('success', 'Le terrain a été supprimé.');
    }
}
