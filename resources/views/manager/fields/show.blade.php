@php
    $days = [1 => 'Lundi', 2 => 'Mardi', 3 => 'Mercredi', 4 => 'Jeudi', 5 => 'Vendredi', 6 => 'Samedi', 7 => 'Dimanche'];
    $slotsByDay = $field->timeSlots->groupBy('day_of_week');
@endphp

<x-app-layout>
    <div class="py-10 bg-gray-50 min-h-screen">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            <a href="{{ route('manager.complexes.show', $field->complex) }}" class="text-sm font-semibold text-indigo-600 hover:text-indigo-800 inline-flex items-center gap-1.5">
                <i class="fa-solid fa-arrow-left"></i> {{ $field->complex->name }}
            </a>

            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden md:flex">
                <div class="md:w-1/3">
                    @if($field->image)
                        <img src="{{ asset('storage/' . $field->image) }}" alt="{{ $field->name }}" class="h-48 md:h-full w-full object-cover">
                    @else
                        <div class="h-48 md:h-full w-full bg-gradient-to-br from-indigo-500 via-indigo-600 to-emerald-500 flex items-center justify-center">
                            <i class="fa-solid fa-table-cells-large text-5xl text-white/80"></i>
                        </div>
                    @endif
                </div>
                <div class="p-6 md:w-2/3 space-y-3">
                    <span class="text-xs font-bold text-indigo-600 uppercase bg-indigo-50 px-3 py-1 rounded-full">{{ $field->sport->name }}</span>
                    <h1 class="text-2xl font-black text-gray-900">{{ $field->name }}</h1>
                    <dl class="grid grid-cols-2 gap-3 text-sm">
                        <div><dt class="text-xs text-gray-400">Surface</dt><dd class="font-semibold text-gray-800">{{ $field->surface_type }}</dd></div>
                        <div><dt class="text-xs text-gray-400">Type</dt><dd class="font-semibold text-gray-800">{{ $field->is_indoor ? 'Couvert' : 'Extérieur' }}</dd></div>
                        <div><dt class="text-xs text-gray-400">Tarif horaire</dt><dd class="font-semibold text-indigo-600">{{ number_format($field->default_hourly_rate, 2) }} DT</dd></div>
                        <div><dt class="text-xs text-gray-400">Statut</dt><dd class="font-semibold {{ $field->is_active ? 'text-emerald-600' : 'text-gray-500' }}">{{ $field->is_active ? 'Actif' : 'Inactif' }}</dd></div>
                    </dl>

                    <div class="flex flex-wrap items-center gap-3 pt-3 border-t border-gray-100">
                        @can('update', $field)
                            <a href="{{ route('manager.fields.edit', $field) }}" class="px-3 py-1.5 text-xs font-semibold text-white bg-indigo-600 hover:bg-indigo-700 rounded-xl inline-flex items-center gap-1.5">
                                <i class="fa-solid fa-pen-to-square"></i> Modifier
                            </a>
                        @endcan
                        @can('delete', $field)
                            <form method="POST" action="{{ route('manager.fields.destroy', $field) }}" onsubmit="return confirm('Supprimer définitivement ce terrain ?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="px-3 py-1.5 text-xs font-semibold text-red-600 bg-red-50 hover:bg-red-100 rounded-xl inline-flex items-center gap-1.5">
                                    <i class="fa-solid fa-trash"></i> Supprimer
                                </button>
                            </form>
                        @endcan
                    </div>
                </div>
            </div>

            <!-- Créneaux hebdomadaires -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                <h2 class="text-lg font-bold text-gray-900 mb-4">Créneaux hebdomadaires</h2>
                @if($field->timeSlots->isEmpty())
                    <p class="text-sm text-gray-500 flex items-center gap-2">
                        <i class="fa-solid fa-circle-info text-amber-500"></i>
                        Aucun créneau n'est configuré : ce terrain ne peut pas encore être réservé.
                    </p>
                @else
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                        @foreach($days as $dayNumber => $dayName)
                            <div class="border border-gray-100 rounded-xl p-3">
                                <h3 class="text-xs font-bold text-gray-500 uppercase mb-2">{{ $dayName }}</h3>
                                @forelse($slotsByDay->get($dayNumber, collect()) as $slot)
                                    <div class="flex justify-between text-xs py-1">
                                        <span class="font-semibold text-gray-800">{{ \Carbon\Carbon::parse($slot->start_time)->format('H:i') }} - {{ \Carbon\Carbon::parse($slot->end_time)->format('H:i') }}</span>
                                        <span class="text-indigo-600 font-bold">{{ number_format($slot->price, 2) }} DT</span>
                                    </div>
                                @empty
                                    <p class="text-xs text-gray-400">Fermé</p>
                                @endforelse
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
