{{-- Tableau des terrains d'un complexe. Variables : $fields --}}
<div class="overflow-x-auto">
    <table class="min-w-full divide-y divide-gray-100">
        <thead class="bg-gray-50 text-xs font-bold text-gray-500 uppercase tracking-wider text-left">
            <tr>
                <th class="px-6 py-3">Terrain</th>
                <th class="px-6 py-3">Sport</th>
                <th class="px-6 py-3">Tarif</th>
                <th class="px-6 py-3">Créneaux</th>
                <th class="px-6 py-3">Statut</th>
                <th class="px-6 py-3 text-right">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100 text-sm">
            @forelse($fields as $field)
                <tr class="hover:bg-gray-50/50">
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-3">
                            @if($field->image)
                                <img src="{{ asset('storage/' . $field->image) }}" alt="" class="h-10 w-14 object-cover rounded-lg">
                            @else
                                <div class="h-10 w-14 rounded-lg bg-indigo-50 flex items-center justify-center text-indigo-400">
                                    <i class="fa-solid fa-table-cells-large"></i>
                                </div>
                            @endif
                            <div>
                                <a href="{{ route('manager.fields.show', $field) }}" class="font-bold text-gray-900 hover:text-indigo-600">{{ $field->name }}</a>
                                <span class="block text-xs text-gray-500">{{ $field->surface_type }} &middot; {{ $field->is_indoor ? 'Couvert' : 'Extérieur' }}</span>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4 text-gray-700">{{ $field->sport->name }}</td>
                    <td class="px-6 py-4 font-bold text-indigo-600">{{ number_format($field->default_hourly_rate, 2) }} DT</td>
                    <td class="px-6 py-4 text-gray-600">{{ $field->time_slots_count ?? $field->timeSlots()->count() }}</td>
                    <td class="px-6 py-4">
                        @if($field->is_active)
                            <span class="px-2 py-0.5 text-xs font-semibold bg-emerald-50 text-emerald-700 rounded-full">Actif</span>
                        @else
                            <span class="px-2 py-0.5 text-xs font-semibold bg-gray-100 text-gray-600 rounded-full">Inactif</span>
                        @endif
                    </td>
                    <td class="px-6 py-4">
                        <div class="flex items-center justify-end gap-4 text-xs font-semibold">
                            @can('update', $field)
                                <a href="{{ route('manager.fields.edit', $field) }}" class="text-gray-600 hover:text-gray-900 inline-flex items-center gap-1">
                                    <i class="fa-solid fa-pen-to-square"></i> Modifier
                                </a>
                            @endcan
                            @can('delete', $field)
                                <form method="POST" action="{{ route('manager.fields.destroy', $field) }}" onsubmit="return confirm('Supprimer définitivement ce terrain ?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-800 inline-flex items-center gap-1">
                                        <i class="fa-solid fa-trash"></i> Supprimer
                                    </button>
                                </form>
                            @endcan
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="px-6 py-8 text-center text-gray-400">Aucun terrain pour ce complexe.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
