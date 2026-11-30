<x-app-layout>
    <div class="py-10 bg-gray-50 min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
            
            <div class="flex justify-between items-center">
                <div>
                    <h1 class="text-2xl font-black text-gray-900">{{ $complex->name }}</h1>
                    <p class="text-sm text-gray-500">Tableau de bord gérant — {{ $complex->city }}</p>
                </div>
                <span class="px-3 py-1 bg-emerald-100 text-emerald-800 rounded-full text-xs font-bold">
                    ✓ Complexe Approuvé
                </span>
            </div>

            <!-- Indicateurs Clés (KPIs) -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm">
                    <span class="text-xs font-bold text-gray-400 uppercase tracking-wider">Terrains Rattachés</span>
                    <p class="text-3xl font-black text-gray-900 mt-2">{{ $fieldsCount }}</p>
                </div>
                <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm">
                    <span class="text-xs font-bold text-gray-400 uppercase tracking-wider">Réservations Aujourd'hui</span>
                    <p class="text-3xl font-black text-indigo-600 mt-2">{{ $todayBookings->count() }}</p>
                </div>
                <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm">
                    <span class="text-xs font-bold text-gray-400 uppercase tracking-wider">Chiffre d'Affaires (Mois)</span>
                    <p class="text-3xl font-black text-emerald-600 mt-2">{{ number_format($monthlyRevenue, 2) }} DT</p>
                </div>
            </div>

            <!-- Planning des Réservations du Jour -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="p-6 border-b border-gray-100">
                    <h2 class="text-lg font-bold text-gray-900">Réservations du jour ({{ now()->translatedFormat('d F Y') }})</h2>
                </div>

                <table class="min-w-full divide-y divide-gray-100">
                    <thead class="bg-gray-50 text-xs font-bold text-gray-500 uppercase tracking-wider text-left">
                        <tr>
                            <th class="px-6 py-4">Client</th>
                            <th class="px-6 py-4">Terrain</th>
                            <th class="px-6 py-4">Heure</th>
                            <th class="px-6 py-4">Montant</th>
                            <th class="px-6 py-4">Statut Paiement</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 text-sm">
                        @forelse($todayBookings as $b)
                            <tr>
                                <td class="px-6 py-4">
                                    <span class="font-bold text-gray-900">{{ $b->user->name }}</span>
                                    <span class="text-xs text-gray-500 block">{{ $b->user->phone ?? 'Sans tél' }}</span>
                                </td>
                                <td class="px-6 py-4 font-semibold text-gray-800">{{ $b->field->name }}</td>
                                <td class="px-6 py-4 text-indigo-600 font-bold">
                                    {{ \Carbon\Carbon::parse($b->timeSlot->start_time)->format('H:i') }} - {{ \Carbon\Carbon::parse($b->timeSlot->end_time)->format('H:i') }}
                                </td>
                                <td class="px-6 py-4 font-bold">{{ number_format($b->total_amount, 2) }} DT</td>
                                <td class="px-6 py-4">
                                    <span class="px-2 py-0.5 rounded text-xs font-semibold {{ $b->payment_status === 'paid' ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">
                                        {{ $b->payment_status === 'paid' ? 'Payé' : 'À régler sur place' }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-8 text-gray-400">
                                    Aucune réservation programmée pour aujourd'hui.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </div>
    </div>
</x-app-layout>