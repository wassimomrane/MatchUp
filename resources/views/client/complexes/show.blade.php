<x-app-layout>
    <div class="py-10 bg-gray-50 min-h-screen">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            <a href="{{ route('client.complexes.index') }}" class="text-sm font-semibold text-indigo-600 hover:text-indigo-800 inline-flex items-center gap-1.5">
                <i class="fa-solid fa-arrow-left"></i> Retour au catalogue
            </a>

            <!-- En-tête du complexe -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                @if($complex->image)
                    <img src="{{ asset('storage/' . $complex->image) }}" alt="{{ $complex->name }}" class="h-64 w-full object-cover">
                @else
                    <div class="h-64 w-full bg-gradient-to-br from-indigo-500 via-indigo-600 to-emerald-500 flex items-center justify-center">
                        <i class="fa-solid fa-futbol text-7xl text-white/80"></i>
                    </div>
                @endif

                <div class="p-6 flex flex-col md:flex-row md:items-start justify-between gap-4">
                    <div>
                        <span class="text-xs font-bold text-indigo-600 uppercase tracking-wider bg-indigo-50 px-2.5 py-1 rounded-full inline-flex items-center gap-1.5">
                            <i class="fa-solid fa-location-dot"></i> {{ $complex->city }}
                        </span>
                        <h1 class="text-3xl font-black text-gray-900 mt-2">{{ $complex->name }}</h1>
                        <p class="text-sm text-gray-500 mt-1">{{ $complex->address }}, {{ $complex->city }}</p>
                    </div>
                    <div class="flex flex-col items-start md:items-end gap-2 text-sm text-gray-600">
                        <span class="flex items-center gap-2"><i class="fa-solid fa-phone text-indigo-500"></i> {{ $complex->phone }}</span>
                        @can('update', $complex)
                            <a href="{{ route('manager.complexes.edit', $complex) }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-indigo-600 hover:underline">
                                <i class="fa-solid fa-pen-to-square"></i> Modifier ce complexe
                            </a>
                        @endcan
                    </div>
                </div>

                @if($complex->description)
                    <p class="px-6 pb-6 text-sm text-gray-600 leading-relaxed">{{ $complex->description }}</p>
                @endif
            </div>

            <!-- Terrains -->
            <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
                <h2 class="text-lg font-bold text-gray-900 mb-4">Terrains disponibles</h2>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    @forelse($complex->fields as $field)
                        <div class="border border-gray-100 rounded-2xl overflow-hidden flex flex-col hover:border-indigo-300 hover:shadow-md transition">
                            @if($field->image)
                                <img src="{{ asset('storage/' . $field->image) }}" alt="{{ $field->name }}" class="h-32 w-full object-cover" loading="lazy">
                            @endif
                            <div class="p-4 flex-1 flex flex-col justify-between gap-3">
                                <div>
                                    <div class="flex items-center justify-between">
                                        <span class="text-xs font-bold text-indigo-600 uppercase">{{ $field->sport->name }}</span>
                                        <span class="text-xs text-gray-500 flex items-center gap-1">
                                            <i class="fa-solid {{ $field->is_indoor ? 'fa-house' : 'fa-sun' }}"></i>
                                            {{ $field->is_indoor ? 'Couvert' : 'Extérieur' }}
                                        </span>
                                    </div>
                                    <h3 class="font-bold text-gray-900 mt-1">{{ $field->name }}</h3>
                                    <p class="text-xs text-gray-500">{{ $field->surface_type }}</p>
                                </div>
                                <div class="flex items-center justify-between">
                                    <span class="font-extrabold text-indigo-600">{{ number_format($field->default_hourly_rate, 2) }} DT</span>
                                    <a href="{{ route('fields.show', $field) }}" class="px-3 py-1.5 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-bold rounded-xl transition inline-flex items-center gap-1.5">
                                        <i class="fa-regular fa-calendar"></i> Voir les créneaux
                                    </a>
                                </div>
                            </div>
                        </div>
                    @empty
                        <p class="text-sm text-gray-500 col-span-full text-center py-6">Aucun terrain actif dans ce complexe pour le moment.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
