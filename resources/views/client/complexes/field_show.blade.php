<x-app-layout>
    <div class="py-10 bg-gray-50 min-h-screen">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            
            <a href="{{ route('complexes.show', $field->complex) }}" class="text-sm font-semibold text-indigo-600 hover:text-indigo-800 inline-flex items-center gap-1.5">
                <i class="fa-solid fa-arrow-left"></i> Retour au complexe
            </a>

            <!-- En-tête Terrain -->
            <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
                <div>
                    <span class="text-xs font-bold text-indigo-600 uppercase bg-indigo-50 px-3 py-1 rounded-full">
                        {{ $field->sport->name }}
                    </span>
                    <h1 class="text-2xl font-black text-gray-900 mt-2">{{ $field->name }}</h1>
                    <p class="text-sm text-gray-500">{{ $field->complex->name }} — {{ $field->complex->address }}, {{ $field->complex->city }}</p>
                </div>
                <div class="text-right">
                    <span class="text-xs text-gray-400 block">Tarif indicatif</span>
                    <span class="text-3xl font-extrabold text-indigo-600">{{ number_format($field->default_hourly_rate, 2) }} DT</span>
                    <span class="text-xs text-gray-500">/ séance</span>
                </div>
            </div>

            <!-- Erreurs de validation de la réservation -->
            @if($errors->any())
                <div class="p-4 bg-red-50 border-l-4 border-red-500 text-red-700 text-sm rounded-r-xl">
                    <i class="fa-solid fa-circle-exclamation me-1"></i> {{ $errors->first() }}
                </div>
            @endif

            <!-- Sélecteur de date -->
            <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
                <form method="GET" action="{{ route('fields.show', $field) }}" class="flex flex-col sm:flex-row items-center justify-between gap-4">
                    <div>
                        <h2 class="text-base font-bold text-gray-900">Sélectionnez une date de match</h2>
                        <p class="text-xs text-gray-500">Les créneaux s'actualisent automatiquement selon le jour choisi.</p>
                    </div>
                    <div class="flex items-center gap-3">
                        <input type="date" name="date" value="{{ $selectedDate }}" min="{{ now()->toDateString() }}" 
                               onchange="this.form.submit()" 
                               class="rounded-xl border-gray-200 text-sm focus:ring-indigo-500 font-semibold text-gray-700 shadow-sm">
                        <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded-xl text-xs font-bold hover:bg-indigo-700 transition">
                            Actualiser
                        </button>
                    </div>
                </form>
            </div>

            <!-- Grille des créneaux horaires -->
            <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
                <h2 class="text-base font-bold text-gray-900 mb-4">Créneaux horaires disponibles le {{ \Carbon\Carbon::parse($selectedDate)->translatedFormat('l d F Y') }}</h2>
                
                @if($timeSlots->isEmpty())
                    <p class="text-sm text-gray-500 py-6 text-center">Aucun créneau configuré pour ce jour de la semaine.</p>
                @else
                    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-4">
                        @foreach($timeSlots as $slot)
                            @php
                                $isBooked = in_array($slot->id, $bookedSlotIds);
                            @endphp

                            <div class="border rounded-2xl p-4 flex flex-col justify-between transition {{ $isBooked ? 'bg-gray-100 border-gray-200 opacity-60' : 'bg-white border-indigo-100 hover:border-indigo-500 hover:shadow-md' }}">
                                <div>
                                    <div class="flex justify-between items-center">
                                        <span class="text-lg font-black text-gray-800">
                                            {{ \Carbon\Carbon::parse($slot->start_time)->format('H:i') }} - {{ \Carbon\Carbon::parse($slot->end_time)->format('H:i') }}
                                        </span>
                                        @if($isBooked)
                                            <span class="px-2 py-0.5 text-xs font-bold bg-red-100 text-red-700 rounded-md">Complet</span>
                                        @else
                                            <span class="px-2 py-0.5 text-xs font-bold bg-emerald-100 text-emerald-700 rounded-md">Disponible</span>
                                        @endif
                                    </div>
                                    <span class="text-sm font-semibold text-indigo-600 mt-2 block">{{ number_format($slot->price, 2) }} DT</span>
                                </div>

                                <div class="mt-4 pt-3 border-t border-gray-100">
                                    @if($isBooked)
                                        <button disabled class="w-full py-2 bg-gray-200 text-gray-400 text-xs font-bold rounded-xl cursor-not-allowed">
                                            Indisponible
                                        </button>
                                    @else
                                        @if(Auth::user()?->isClient())
                                            <form method="POST" action="{{ route('client.bookings.store') }}">
                                                @csrf
                                                <input type="hidden" name="field_id" value="{{ $field->id }}">
                                                <input type="hidden" name="timeslot_id" value="{{ $slot->id }}">
                                                <input type="hidden" name="booking_date" value="{{ $selectedDate }}">
                                                
                                                <div class="mb-2">
                                                    <select name="payment_type" class="w-full text-xs rounded-lg border-gray-200 py-1.5 focus:ring-indigo-400">
                                                        <option value="on_site">Paiement sur place</option>
                                                        <option value="online">Paiement en ligne (Simulé)</option>
                                                    </select>
                                                </div>

                                                <button type="submit" class="w-full py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-bold rounded-xl shadow transition">
                                                    Réserver ce créneau
                                                </button>
                                            </form>
                                        @elseguest
                                            <a href="{{ route('login') }}" class="block text-center w-full py-2 bg-gray-900 hover:bg-black text-white text-xs font-bold rounded-xl shadow transition">
                                                Connexion pour réserver
                                            </a>
                                        @else
                                            <span class="block text-center w-full py-2 bg-gray-100 text-gray-500 text-xs font-semibold rounded-xl">
                                                Réservation réservée aux comptes joueurs
                                            </span>
                                        @endif
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

        </div>
    </div>
</x-app-layout>