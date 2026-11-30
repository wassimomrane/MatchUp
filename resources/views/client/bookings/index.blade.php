<x-app-layout>
    <div class="py-10 bg-gray-50 min-h-screen">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            <div class="flex justify-between items-center">
                <h1 class="text-2xl font-black text-gray-900">Mes Réservations</h1>
                <a href="{{ route('client.complexes.index') }}" class="px-4 py-2 bg-indigo-600 text-white text-sm font-semibold rounded-xl hover:bg-indigo-700 transition inline-flex items-center gap-2">
                    <i class="fa-solid fa-plus"></i> Nouveau match
                </a>
            </div>

            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-100">
                    <thead class="bg-gray-50 text-xs font-bold text-gray-500 uppercase tracking-wider text-left">
                        <tr>
                            <th class="px-6 py-4">Terrain / Complexe</th>
                            <th class="px-6 py-4">Date & Créneau</th>
                            <th class="px-6 py-4">Montant</th>
                            <th class="px-6 py-4">Statut</th>
                            <th class="px-6 py-4">Paiement</th>
                            <th class="px-6 py-4 text-right">Actions</th>
                        </tr>
                    </thead>
                    @forelse($bookings as $booking)
                        @php
                            $canPublish = $booking->status === 'confirmed'
                                && ! $booking->openMatch
                                && $booking->booking_date->gte(today());
                        @endphp
                        <tbody x-data="{ publishing: {{ (int) old('booking_id') === $booking->id ? 'true' : 'false' }} }" class="divide-y divide-gray-100 text-sm border-b border-gray-100">
                            <tr class="hover:bg-gray-50/50 transition">
                                <td class="px-6 py-4">
                                    <span class="font-bold text-gray-900 block">{{ $booking->field->name }}</span>
                                    <span class="text-xs text-gray-500">{{ $booking->field->complex->name }} ({{ $booking->field->complex->city }})</span>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="font-semibold text-gray-800 block">
                                        {{ $booking->booking_date->translatedFormat('d M Y') }}
                                    </span>
                                    <span class="text-xs text-indigo-600 font-medium">
                                        {{ \Carbon\Carbon::parse($booking->timeSlot->start_time)->format('H:i') }} - {{ \Carbon\Carbon::parse($booking->timeSlot->end_time)->format('H:i') }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 font-bold text-gray-900">
                                    {{ number_format($booking->total_amount, 2) }} DT
                                </td>
                                <td class="px-6 py-4">
                                    @if($booking->status === 'confirmed')
                                        <span class="px-2.5 py-1 text-xs font-semibold bg-emerald-50 text-emerald-700 rounded-full">Confirmée</span>
                                    @elseif($booking->status === 'cancelled')
                                        <span class="px-2.5 py-1 text-xs font-semibold bg-red-50 text-red-700 rounded-full">Annulée</span>
                                    @elseif($booking->status === 'completed')
                                        <span class="px-2.5 py-1 text-xs font-semibold bg-gray-100 text-gray-700 rounded-full">Terminée</span>
                                    @else
                                        <span class="px-2.5 py-1 text-xs font-semibold bg-amber-50 text-amber-700 rounded-full">En attente</span>
                                    @endif
                                    @if($booking->openMatch)
                                        <span class="mt-1 block text-[11px] font-semibold text-indigo-600"><i class="fa-solid fa-users me-1"></i>Match ouvert publié</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-xs">
                                    <span class="font-medium text-gray-700 block">{{ $booking->payment_type === 'online' ? 'En ligne' : 'Sur place' }}</span>
                                    <span class="{{ $booking->payment_status === 'paid' ? 'text-emerald-600' : 'text-amber-600' }} font-bold">
                                        @switch($booking->payment_status)
                                            @case('paid') Payé @break
                                            @case('refunded') Remboursé @break
                                            @default À régler
                                        @endswitch
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <div class="flex items-center justify-end gap-4">
                                        @if($canPublish)
                                            @can('create', [App\Models\OpenMatch::class, $booking])
                                                <button type="button" @click="publishing = ! publishing" class="text-xs font-semibold text-indigo-600 hover:text-indigo-800 inline-flex items-center gap-1">
                                                    <i class="fa-solid fa-bullhorn"></i> Publier un match
                                                </button>
                                            @endcan
                                        @endif

                                        @if($booking->status === 'confirmed')
                                            @can('delete', $booking)
                                                <form method="POST" action="{{ route('client.bookings.destroy', $booking) }}" onsubmit="return confirm('Confirmer l\'annulation de cette réservation ?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="text-xs font-semibold text-red-600 hover:text-red-800 inline-flex items-center gap-1">
                                                        <i class="fa-solid fa-xmark"></i> Annuler
                                                    </button>
                                                </form>
                                            @endcan
                                        @else
                                            <span class="text-xs text-gray-400">&mdash;</span>
                                        @endif
                                    </div>
                                </td>
                            </tr>

                            @if($canPublish)
                                <tr x-show="publishing" x-cloak class="bg-indigo-50/40">
                                    <td colspan="6" class="px-6 py-5">
                                        <form method="POST" action="{{ route('client.matches.store') }}" class="grid grid-cols-1 md:grid-cols-4 gap-4">
                                            @csrf
                                            <input type="hidden" name="booking_id" value="{{ $booking->id }}">
                                            @php $isCurrent = (int) old('booking_id') === $booking->id; @endphp

                                            <div class="md:col-span-2">
                                                <label for="title-{{ $booking->id }}" class="block text-xs font-semibold text-gray-600 mb-1">Titre de l'annonce</label>
                                                <input type="text" id="title-{{ $booking->id }}" name="title" value="{{ $isCurrent ? old('title') : '' }}" maxlength="150" placeholder="Ex: Il manque 2 joueurs pour un match amical" class="w-full rounded-xl border-gray-200 text-sm focus:ring-indigo-500 focus:border-indigo-500">
                                                @if($isCurrent) @error('title') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror @endif
                                            </div>
                                            <div>
                                                <label for="players-{{ $booking->id }}" class="block text-xs font-semibold text-gray-600 mb-1">Nombre total de joueurs</label>
                                                <input type="number" id="players-{{ $booking->id }}" name="required_players" min="2" max="20" value="{{ $isCurrent ? old('required_players') : 4 }}" class="w-full rounded-xl border-gray-200 text-sm focus:ring-indigo-500 focus:border-indigo-500">
                                                @if($isCurrent) @error('required_players') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror @endif
                                            </div>
                                            <div>
                                                <label for="level-{{ $booking->id }}" class="block text-xs font-semibold text-gray-600 mb-1">Niveau</label>
                                                <select id="level-{{ $booking->id }}" name="level" class="w-full rounded-xl border-gray-200 text-sm focus:ring-indigo-500 focus:border-indigo-500">
                                                    @foreach(['all' => 'Tous niveaux', 'beginner' => 'Débutant', 'intermediate' => 'Intermédiaire', 'advanced' => 'Confirmé'] as $value => $label)
                                                        <option value="{{ $value }}" @selected($isCurrent && old('level') === $value)>{{ $label }}</option>
                                                    @endforeach
                                                </select>
                                                @if($isCurrent) @error('level') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror @endif
                                            </div>
                                            <div class="md:col-span-3">
                                                <label for="description-{{ $booking->id }}" class="block text-xs font-semibold text-gray-600 mb-1">Description (facultatif)</label>
                                                <textarea id="description-{{ $booking->id }}" name="description" rows="2" maxlength="1000" class="w-full rounded-xl border-gray-200 text-sm focus:ring-indigo-500 focus:border-indigo-500">{{ $isCurrent ? old('description') : '' }}</textarea>
                                                @if($isCurrent)
                                                    @error('description') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                                                    @error('booking_id') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                                                @endif
                                            </div>
                                            <div class="flex items-end gap-2">
                                                <button type="submit" class="flex-1 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-bold rounded-xl shadow transition inline-flex items-center justify-center gap-1.5">
                                                    <i class="fa-solid fa-paper-plane"></i> Publier
                                                </button>
                                                <button type="button" @click="publishing = false" class="py-2.5 px-3 text-xs font-semibold text-gray-500 hover:text-gray-700">
                                                    Fermer
                                                </button>
                                            </div>
                                        </form>
                                    </td>
                                </tr>
                            @endif
                        </tbody>
                    @empty
                        <tbody>
                            <tr>
                                <td colspan="6" class="text-center py-8 text-gray-400">
                                    Vous n'avez pas encore effectué de réservation.
                                </td>
                            </tr>
                        </tbody>
                    @endforelse
                </table>
            </div>

            <div>
                {{ $bookings->links() }}
            </div>
        </div>
    </div>
</x-app-layout>
