<x-app-layout>
    <div class="py-10 bg-gray-50 min-h-screen">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
            
            <!-- En-tête -->
            <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
                <div>
                    <div class="flex items-center gap-3">
                        <div class="p-3 bg-indigo-600 text-white rounded-xl shadow-md">
                            <i class="fa-solid fa-users text-2xl"></i>
                        </div>
                        <div>
                            <h1 class="text-3xl font-black text-gray-900 tracking-tight">Matchs Ouverts & Communauté</h1>
                            <p class="text-sm text-gray-500 mt-1">Trouvez des coéquipiers ou des adversaires pour compléter vos parties.</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Messages Flash -->
            @if(session('success'))
                <div class="p-4 bg-emerald-50 border-l-4 border-emerald-500 text-emerald-700 text-sm rounded-r-xl flex items-center gap-2">
                    <i class="fa-solid fa-circle-check text-emerald-500"></i>
                    <span>{{ session('success') }}</span>
                </div>
            @endif
            @if(session('error'))
                <div class="p-4 bg-red-50 border-l-4 border-red-500 text-red-700 text-sm rounded-r-xl flex items-center gap-2">
                    <i class="fa-solid fa-circle-exclamation text-red-500"></i>
                    <span>{{ session('error') }}</span>
                </div>
            @endif

            <!-- Grille des Matchs Ouverts -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @forelse($matches as $match)
                    @php
                        $isParticipant = $match->participants->contains('id', Auth::id());
                        $isFull = $match->current_players >= $match->required_players;
                        $isCreator = $match->creator_id === Auth::id();
                    @endphp

                    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6 flex flex-col justify-between hover:shadow-md transition">
                        <div>
                            <!-- Header de la carte -->
                            <div class="flex justify-between items-start mb-3">
                                <span class="px-2.5 py-1 text-xs font-bold bg-indigo-50 text-indigo-700 rounded-full uppercase flex items-center gap-1.5">
                                    <i class="fa-solid fa-medal"></i> {{ $match->booking->field->sport->name }}
                                </span>
                                <span class="text-xs font-semibold px-2.5 py-1 rounded-full flex items-center gap-1
                                    {{ $match->level === 'beginner' ? 'bg-blue-50 text-blue-700' : ($match->level === 'intermediate' ? 'bg-amber-50 text-amber-700' : 'bg-purple-50 text-purple-700') }}">
                                    <i class="fa-solid fa-gauge-high"></i> Niveau : {{ ucfirst($match->level) }}
                                </span>
                            </div>

                            <h3 class="text-lg font-bold text-gray-900 mt-2">{{ $match->title }}</h3>
                            <p class="text-xs text-gray-500 mt-1 flex items-center gap-1">
                                <i class="fa-solid fa-location-dot text-indigo-500"></i>
                                <span>{{ $match->booking->field->name }} ({{ $match->booking->field->complex->name }})</span>
                            </p>
                            
                            <!-- Date & Heure -->
                            <div class="mt-4 p-3 bg-gray-50 rounded-xl flex items-center justify-between text-xs">
                                <span class="font-bold text-gray-700 flex items-center gap-1.5">
                                    <i class="fa-regular fa-calendar-days text-indigo-500"></i>
                                    {{ $match->booking->booking_date->translatedFormat('d M Y') }}
                                </span>
                                <span class="font-bold text-indigo-600 flex items-center gap-1.5">
                                    <i class="fa-regular fa-clock"></i>
                                    {{ \Carbon\Carbon::parse($match->booking->timeSlot->start_time)->format('H:i') }}
                                </span>
                            </div>

                            @if($match->description)
                                <p class="text-xs text-gray-600 mt-3 italic bg-indigo-50/30 p-2.5 rounded-lg border-l-2 border-indigo-200">
                                    "{{ $match->description }}"
                                </p>
                            @endif

                            <!-- Jauge de joueurs -->
                            <div class="mt-4">
                                <div class="flex justify-between text-xs font-semibold mb-1">
                                    <span class="text-gray-600 flex items-center gap-1">
                                        <i class="fa-solid fa-user-group text-gray-400"></i> Places occupées
                                    </span>
                                    <span class="{{ $isFull ? 'text-red-600' : 'text-emerald-600' }}">
                                        {{ $match->current_players }} / {{ $match->required_players }}
                                    </span>
                                </div>
                                <div class="w-full bg-gray-100 rounded-full h-2">
                                    <div class="h-2 rounded-full {{ $isFull ? 'bg-red-500' : 'bg-emerald-500' }}" 
                                         style="width: {{ ($match->current_players / $match->required_players) * 100 }}%">
                                    </div>
                                </div>
                            </div>

                            <!-- Organisateur -->
                            <div class="mt-3 text-xs text-gray-400 flex items-center gap-1">
                                <i class="fa-solid fa-user-tie"></i> Organisé par : <span class="font-medium text-gray-600">{{ $match->creator->name }}</span>
                            </div>
                        </div>

                        <!-- Boutons d'action -->
                        <div class="mt-6 pt-4 border-t border-gray-100">
                            @if($isCreator)
                                <span class="block text-center text-xs font-bold text-gray-400 py-2 bg-gray-50 rounded-xl flex items-center justify-center gap-1.5">
                                    <i class="fa-solid fa-crown text-amber-500"></i> Vous êtes l'organisateur
                                </span>
                            @elseif($isParticipant)
                                <form method="POST" action="{{ route('client.matches.leave', $match) }}">
                                    @csrf
                                    <button type="submit" class="w-full py-2 bg-red-50 hover:bg-red-100 text-red-600 text-xs font-bold rounded-xl transition flex items-center justify-center gap-1.5">
                                        <i class="fa-solid fa-right-from-bracket"></i> Quitter le match
                                    </button>
                                </form>
                            @elseif($isFull)
                                <button disabled class="w-full py-2 bg-gray-100 text-gray-400 text-xs font-bold rounded-xl cursor-not-allowed flex items-center justify-center gap-1.5">
                                    <i class="fa-solid fa-ban"></i> Match Complet
                                </button>
                            @else
                                <form method="POST" action="{{ route('client.matches.join', $match) }}">
                                    @csrf
                                    <button type="submit" class="w-full py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-bold rounded-xl shadow transition flex items-center justify-center gap-1.5">
                                        <i class="fa-solid fa-user-plus"></i> Rejoindre la partie
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="col-span-full text-center py-12 bg-white rounded-2xl border border-gray-100">
                        <div class="text-4xl text-gray-300 mb-3">
                            <i class="fa-solid fa-ghost"></i>
                        </div>
                        <p class="text-gray-500 text-base">Aucun match ouvert pour le moment.</p>
                        <p class="text-xs text-gray-400 mt-1">Réservez un terrain pour publier la première annonce !</p>
                    </div>
                @endforelse
            </div>

            <div class="mt-6">
                {{ $matches->links() }}
            </div>
        </div>
    </div>
</x-app-layout>