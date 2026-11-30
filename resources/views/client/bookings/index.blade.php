<x-app-layout>
    <div class="py-10 bg-gray-50 min-h-screen">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            
            <div class="flex justify-between items-center">
                <h1 class="text-2xl font-black text-gray-900">Mes Réservations</h1>
                <a href="{{ route('home') }}" class="px-4 py-2 bg-indigo-600 text-white text-sm font-semibold rounded-xl hover:bg-indigo-700 transition">
                    + Nouveau match
                </a>
            </div>

            <!-- Messages Flash -->
            @if(session('success'))
                <div class="p-4 bg-emerald-50 border-l-4 border-emerald-500 text-emerald-700 text-sm rounded-r-xl">
                    {{ session('success') }}
                </div>
            @endif
            @if(session('error'))
                <div class="p-4 bg-red-50 border-l-4 border-red-500 text-red-700 text-sm rounded-r-xl">
                    {{ session('error') }}
                </div>
            @endif

            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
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
                    <tbody class="divide-y divide-gray-100 text-sm">
                        @forelse($bookings as $booking)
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
                                    @else
                                        <span class="px-2.5 py-1 text-xs font-semibold bg-gray-50 text-gray-700 rounded-full">{{ ucfirst($booking->status) }}</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-xs">
                                    <span class="font-medium text-gray-700 block">{{ $booking->payment_type === 'online' ? 'En ligne' : 'Sur place' }}</span>
                                    <span class="{{ $booking->payment_status === 'paid' ? 'text-emerald-600' : 'text-amber-600' }} font-bold">
                                        {{ $booking->payment_status === 'paid' ? 'Payé' : 'À régler' }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-right">
                                    @if($booking->status === 'confirmed')
                                        <form method="POST" action="{{ route('client.bookings.cancel', $booking) }}" onsubmit="return confirm('Confirmer l\'annulation de cette réservation ?');">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="text-xs font-semibold text-red-600 hover:text-red-800 hover:underline">
                                                Annuler
                                            </button>
                                        </form>
                                    @else
                                        <span class="text-xs text-gray-400">—</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-8 text-gray-400">
                                    Vous n'avez pas encore effectué de réservation.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div>
                {{ $bookings->links() }}
            </div>
        </div>
    </div>
</x-app-layout>