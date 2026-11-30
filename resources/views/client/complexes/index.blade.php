<x-app-layout>
    <div class="py-10 bg-gray-50 min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
            
            <!-- Hero / Filtres -->
            <div class="bg-gradient-to-r from-indigo-700 to-indigo-900 rounded-3xl p-8 text-white shadow-xl">
                <h1 class="text-3xl font-extrabold tracking-tight">Réservez votre terrain de sport en quelques clics</h1>
                <p class="mt-2 text-indigo-100">Football, Padel, Tennis — Trouvez les meilleurs terrains disponibles en temps réel.</p>

                <!-- Formulaire de Recherche -->
                <form method="GET" action="{{ route('home') }}" class="mt-6 grid grid-cols-1 md:grid-cols-3 gap-4 bg-white/10 p-4 rounded-2xl backdrop-blur-md">
                    <div>
                        <label class="block text-xs font-semibold text-indigo-200 mb-1">Ville</label>
                        <input type="text" name="city" value="{{ request('city') }}" placeholder="Ex: Sfax, Tunis..." class="w-full rounded-xl border-none text-gray-900 text-sm focus:ring-2 focus:ring-indigo-300">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-indigo-200 mb-1">Sport</label>
                        <select name="sport_id" class="w-full rounded-xl border-none text-gray-900 text-sm focus:ring-2 focus:ring-indigo-300">
                            <option value="">Tous les sports</option>
                            @foreach($sports as $sport)
                                <option value="{{ $sport->id }}" {{ request('sport_id') == $sport->id ? 'selected' : '' }}>
                                    {{ $sport->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="flex items-end">
                        <button type="submit" class="w-full py-2.5 px-4 bg-emerald-500 hover:bg-emerald-600 font-semibold text-white rounded-xl shadow transition">
                            Rechercher un créneau
                        </button>
                    </div>
                </form>
            </div>

            <!-- Liste des Complexes et Terrains -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @forelse($complexes as $complex)
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden flex flex-col justify-between hover:shadow-md transition">
                        <div class="p-6">
                            <div class="flex justify-between items-start">
                                <div>
                                    <span class="text-xs font-bold text-indigo-600 uppercase tracking-wider bg-indigo-50 px-2.5 py-1 rounded-full">
                                        📍 {{ $complex->city }}
                                    </span>
                                    <h2 class="text-xl font-bold text-gray-900 mt-2">{{ $complex->name }}</h2>
                                    <p class="text-sm text-gray-500 mt-1">{{ $complex->address }}</p>
                                </div>
                            </div>
                            
                            <p class="text-sm text-gray-600 mt-3 line-clamp-2">{{ $complex->description }}</p>

                            <!-- Terrains disponibles dans ce complexe -->
                            <div class="mt-6 border-t border-gray-100 pt-4">
                                <h3 class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-3">Terrains disponibles :</h3>
                                <div class="space-y-2">
                                    @foreach($complex->fields as $field)
                                        <div class="flex items-center justify-between p-2.5 bg-gray-50 rounded-xl hover:bg-indigo-50/50 transition">
                                            <div>
                                                <span class="font-medium text-sm text-gray-800">{{ $field->name }}</span>
                                                <span class="block text-xs text-gray-500">{{ $field->sport->name }} • {{ $field->surface_type }}</span>
                                            </div>
                                            <div class="text-right">
                                                <span class="font-bold text-indigo-600 text-sm">{{ number_format($field->default_hourly_rate, 2) }} DT</span>
                                                <a href="{{ route('fields.show', $field) }}" class="block text-xs text-emerald-600 font-semibold hover:underline mt-0.5">
                                                    Créneaux →
                                                </a>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>

                        <div class="bg-gray-50 px-6 py-3 border-t border-gray-100 text-xs text-gray-500 flex justify-between items-center">
                            <span>📞 {{ $complex->phone }}</span>
                            <span class="text-emerald-600 font-semibold">● Ouvert aux réservations</span>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full text-center py-12 bg-white rounded-2xl border border-gray-100">
                        <p class="text-gray-500 text-lg">Aucun complexe ne correspond à vos critères.</p>
                    </div>
                @endforelse
            </div>

            <div class="mt-6">
                {{ $complexes->links() }}
            </div>
        </div>
    </div>
</x-app-layout>