<x-app-layout>
    <div class="py-10 bg-gray-50 min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">

            <!-- Hero / Filtres -->
            <div class="bg-gradient-to-r from-indigo-700 to-indigo-900 rounded-3xl p-8 text-white shadow-xl">
                <h1 class="text-3xl font-extrabold tracking-tight">Réservez votre terrain de sport en quelques clics</h1>
                <p class="mt-2 text-indigo-100">Football, Padel, Tennis — Trouvez les meilleurs terrains disponibles en temps réel.</p>

                <!-- Formulaire de Recherche -->
                <form method="GET" action="{{ route('client.complexes.index') }}" class="mt-6 grid grid-cols-1 md:grid-cols-3 gap-4 bg-white/10 p-4 rounded-2xl backdrop-blur-md">
                    <div>
                        <label for="city" class="block text-xs font-semibold text-indigo-200 mb-1">Ville</label>
                        <input type="text" id="city" name="city" value="{{ request('city') }}" placeholder="Ex: Sfax, Tunis..." class="w-full rounded-xl border-none text-gray-900 text-sm focus:ring-2 focus:ring-indigo-300">
                    </div>
                    <div>
                        <label for="sport_id" class="block text-xs font-semibold text-indigo-200 mb-1">Sport</label>
                        <select id="sport_id" name="sport_id" class="w-full rounded-xl border-none text-gray-900 text-sm focus:ring-2 focus:ring-indigo-300">
                            <option value="">Tous les sports</option>
                            @foreach($sports as $sport)
                                <option value="{{ $sport->id }}" @selected(request('sport_id') == $sport->id)>
                                    {{ $sport->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="flex items-end">
                        <button type="submit" class="w-full py-2.5 px-4 bg-emerald-500 hover:bg-emerald-600 font-semibold text-white rounded-xl shadow transition flex items-center justify-center gap-2">
                            <i class="fa-solid fa-magnifying-glass"></i> Rechercher un créneau
                        </button>
                    </div>
                </form>
            </div>

            <!-- Liste des Complexes et Terrains -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @forelse($complexes as $complex)
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden flex flex-col justify-between hover:shadow-md transition">
                        <div>
                            <!-- Image de couverture (repli : dégradé + icône) -->
                            <a href="{{ route('complexes.show', $complex) }}" class="block">
                                @if($complex->image)
                                    <img src="{{ asset('storage/' . $complex->image) }}" alt="{{ $complex->name }}" class="h-40 w-full object-cover" loading="lazy">
                                @else
                                    <div class="h-40 w-full bg-gradient-to-br from-indigo-500 via-indigo-600 to-emerald-500 flex items-center justify-center">
                                        <i class="fa-solid fa-futbol text-5xl text-white/80"></i>
                                    </div>
                                @endif
                            </a>

                            <div class="p-6">
                                <span class="text-xs font-bold text-indigo-600 uppercase tracking-wider bg-indigo-50 px-2.5 py-1 rounded-full inline-flex items-center gap-1.5">
                                    <i class="fa-solid fa-location-dot"></i> {{ $complex->city }}
                                </span>
                                <h2 class="text-xl font-bold text-gray-900 mt-2">
                                    <a href="{{ route('complexes.show', $complex) }}" class="hover:text-indigo-600 transition">{{ $complex->name }}</a>
                                </h2>
                                <p class="text-sm text-gray-500 mt-1">{{ $complex->address }}</p>

                                <p class="text-sm text-gray-600 mt-3 line-clamp-2">{{ $complex->description }}</p>

                                <!-- Terrains disponibles dans ce complexe -->
                                <div class="mt-6 border-t border-gray-100 pt-4">
                                    <h3 class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-3">Terrains disponibles :</h3>
                                    <div class="space-y-2">
                                        @forelse($complex->fields as $field)
                                            <div class="flex items-center justify-between p-2.5 bg-gray-50 rounded-xl hover:bg-indigo-50/50 transition">
                                                <div>
                                                    <span class="font-medium text-sm text-gray-800">{{ $field->name }}</span>
                                                    <span class="block text-xs text-gray-500">{{ $field->sport->name }} &middot; {{ $field->surface_type }}</span>
                                                </div>
                                                <div class="text-right">
                                                    <span class="font-bold text-indigo-600 text-sm">{{ number_format($field->default_hourly_rate, 2) }} DT</span>
                                                    <a href="{{ route('fields.show', $field) }}" class="flex items-center justify-end gap-1 text-xs text-emerald-600 font-semibold hover:underline mt-0.5">
                                                        Créneaux <i class="fa-solid fa-arrow-right text-[10px]"></i>
                                                    </a>
                                                </div>
                                            </div>
                                        @empty
                                            <p class="text-xs text-gray-400">Aucun terrain actif pour le moment.</p>
                                        @endforelse
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="bg-gray-50 px-6 py-3 border-t border-gray-100 text-xs text-gray-500 flex justify-between items-center">
                            <span class="flex items-center gap-1.5"><i class="fa-solid fa-phone"></i> {{ $complex->phone }}</span>
                            <span class="text-emerald-600 font-semibold flex items-center gap-1.5">
                                <i class="fa-solid fa-circle text-[6px]"></i> Ouvert aux réservations
                            </span>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full text-center py-12 bg-white rounded-2xl border border-gray-100">
                        <i class="fa-solid fa-magnifying-glass text-3xl text-gray-300 mb-3"></i>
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
