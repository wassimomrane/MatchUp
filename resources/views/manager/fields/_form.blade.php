{{-- Formulaire partagé création / modification d'un terrain. Variables : $field (Field|null), $sports --}}
@php
    $inputClass = 'mt-1 block w-full rounded-xl border-gray-200 text-sm focus:border-indigo-500 focus:ring-indigo-500';
    $isIndoor = old('is_indoor', $field?->is_indoor ?? false);
    $isActive = old('is_active', $field?->is_active ?? true);
@endphp

<div class="grid grid-cols-1 md:grid-cols-2 gap-5">
    <div>
        <label for="name" class="block text-sm font-semibold text-gray-700">Nom du terrain</label>
        <input type="text" id="name" name="name" value="{{ old('name', $field?->name) }}" required maxlength="100" class="{{ $inputClass }}">
        @error('name') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="sport_id" class="block text-sm font-semibold text-gray-700">Sport</label>
        <select id="sport_id" name="sport_id" required class="{{ $inputClass }}">
            <option value="">Choisir un sport</option>
            @foreach($sports as $sport)
                <option value="{{ $sport->id }}" @selected((string) old('sport_id', $field?->sport_id) === (string) $sport->id)>{{ $sport->name }}</option>
            @endforeach
        </select>
        @error('sport_id') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="surface_type" class="block text-sm font-semibold text-gray-700">Type de surface</label>
        <input type="text" id="surface_type" name="surface_type" value="{{ old('surface_type', $field?->surface_type) }}" required maxlength="50" placeholder="Ex: Gazon synthétique" class="{{ $inputClass }}">
        @error('surface_type') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="default_hourly_rate" class="block text-sm font-semibold text-gray-700">Tarif horaire (DT)</label>
        <input type="number" id="default_hourly_rate" name="default_hourly_rate" value="{{ old('default_hourly_rate', $field?->default_hourly_rate) }}" required min="0" max="9999.99" step="0.01" class="{{ $inputClass }}">
        @error('default_hourly_rate') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="image" class="block text-sm font-semibold text-gray-700">Photo du terrain</label>
        <input type="file" id="image" name="image" accept="image/*"
               class="mt-1 block w-full text-sm text-gray-600 file:me-3 file:rounded-lg file:border-0 file:bg-indigo-50 file:px-3 file:py-2 file:text-sm file:font-semibold file:text-indigo-700 hover:file:bg-indigo-100">
        <p class="mt-1 text-xs text-gray-400">JPG, PNG ou WebP, 2 Mo maximum.</p>
        @error('image') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
    </div>

    <div class="flex flex-col justify-center gap-3">
        <label class="inline-flex items-center gap-2 text-sm text-gray-700">
            <input type="checkbox" name="is_indoor" value="1" @checked($isIndoor) class="rounded border-gray-300 text-indigo-600 focus:ring-indigo-500">
            Terrain couvert
        </label>
        <label class="inline-flex items-center gap-2 text-sm text-gray-700">
            <input type="checkbox" name="is_active" value="1" @checked($isActive) class="rounded border-gray-300 text-indigo-600 focus:ring-indigo-500">
            Terrain actif (ouvert aux réservations)
        </label>
    </div>

    @if($field?->image)
        <div class="md:col-span-2 flex items-center gap-4 p-3 bg-gray-50 rounded-xl">
            <img src="{{ asset('storage/' . $field->image) }}" alt="Photo actuelle" class="h-16 w-24 object-cover rounded-lg">
            <label class="inline-flex items-center gap-2 text-sm text-gray-600">
                <input type="checkbox" name="remove_image" value="1" @checked(old('remove_image')) class="rounded border-gray-300 text-red-600 focus:ring-red-500">
                Supprimer la photo actuelle
            </label>
        </div>
    @endif
</div>
