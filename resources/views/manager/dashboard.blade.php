<x-app-layout>
    <div class="py-10 bg-gray-50 min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
            
            <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
                <div>
                    <h1 class="text-2xl font-black text-gray-900">Tableau de bord gérant</h1>
                    <p class="text-sm text-gray-500">{{ $complexes->count() }} complexe(s) sous votre gestion</p>
                </div>
                <a href="{{ route('manager.complexes.create') }}" class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold rounded-xl shadow transition inline-flex items-center gap-2">
                    <i class="fa-solid fa-plus"></i> Nouveau complexe
                </a>
            </div>

            <!-- Mes complexes -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="p-6 border-b border-gray-100 flex items-center justify-between">
                    <h2 class="text-lg font-bold text-gray-900">Mes complexes</h2>
                    <a href="{{ route('manager.complexes.index') }}" class="text-xs font-semibold text-indigo-600 hover:underline inline-flex items-center gap-1">
                        Tout gérer <i class="fa-solid fa-arrow-right text-[10px]"></i>
                    </a>
                </div>
                <ul class="divide-y divide-gray-100">
                    @forelse($complexes as $complex)
                        <li class="px-6 py-4 flex items-center justify-between gap-4">
                            <div>
                                <a href="{{ route('manager.complexes.show', $complex) }}" class="font-bold text-gray-900 hover:text-indigo-600">{{ $complex->name }}</a>
                                <span class="block text-xs text-gray-500">{{ $complex->city }} &middot; {{ $complex->fields_count }} terrain(s)</span>
                            </div>
                            @include('manager.complexes._status', ['complex' => $complex])
                        </li>
                    @empty
                        <li class="px-6 py-8 text-center text-sm text-gray-500">
                            Vous n'avez encore aucun complexe.
                            <a href="{{ route('manager.complexes.create') }}" class="font-semibold text-indigo-600 hover:underline">Créer mon premier complexe</a>
                        </li>
                    @endforelse
                </ul>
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