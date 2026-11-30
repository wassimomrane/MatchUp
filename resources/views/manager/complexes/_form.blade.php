{{-- Formulaire partagé création / modification d'un complexe. Variables : $complex (Complex|null) --}}
@php
    $inputClass = 'mt-1 block w-full rounded-xl border-gray-200 text-sm focus:border-indigo-500 focus:ring-indigo-500';
@endphp

<div class="grid grid-cols-1 md:grid-cols-2 gap-5">
    <div class="md:col-span-2">
        <label for="name" class="block text-sm font-semibold text-gray-700">Nom du complexe</label>
        <input type="text" id="name" name="name" value="{{ old('name', $complex?->name) }}" required maxlength="150" class="{{ $inputClass }}">
        @error('name') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="address" class="block text-sm font-semibold text-gray-700">Adresse</label>
        <input type="text" id="address" name="address" value="{{ old('address', $complex?->address) }}" required maxlength="255" class="{{ $inputClass }}">
        @error('address') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="city" class="block text-sm font-semibold text-gray-700">Ville</label>
        <input type="text" id="city" name="city" value="{{ old('city', $complex?->city) }}" required maxlength="100" class="{{ $inputClass }}">
        @error('city') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="phone" class="block text-sm font-semibold text-gray-700">Téléphone</label>
        <input type="tel" id="phone" name="phone" value="{{ old('phone', $complex?->phone) }}" required maxlength="20" class="{{ $inputClass }}">
        @error('phone') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="image" class="block text-sm font-semibold text-gray-700">Image de couverture</label>
        <input type="file" id="image" name="image" accept="image/*"
               class="mt-1 block w-full text-sm text-gray-600 file:me-3 file:rounded-lg file:border-0 file:bg-indigo-50 file:px-3 file:py-2 file:text-sm file:font-semibold file:text-indigo-700 hover:file:bg-indigo-100">
        <p class="mt-1 text-xs text-gray-400">JPG, PNG ou WebP, 2 Mo maximum.</p>
        @error('image') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
    </div>

    @if($complex?->image)
        <div class="md:col-span-2 flex items-center gap-4 p-3 bg-gray-50 rounded-xl">
            <img src="{{ asset('storage/' . $complex->image) }}" alt="Image actuelle" class="h-16 w-24 object-cover rounded-lg">
            <label class="inline-flex items-center gap-2 text-sm text-gray-600">
                <input type="checkbox" name="remove_image" value="1" @checked(old('remove_image')) class="rounded border-gray-300 text-red-600 focus:ring-red-500">
                Supprimer l'image actuelle
            </label>
        </div>
    @endif

    <div class="md:col-span-2">
        <label for="description" class="block text-sm font-semibold text-gray-700">Description</label>
        <textarea id="description" name="description" rows="4" maxlength="2000" class="{{ $inputClass }}">{{ old('description', $complex?->description) }}</textarea>
        @error('description') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
    </div>
</div>
