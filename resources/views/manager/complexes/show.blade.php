<x-app-layout>
    <div class="py-10 bg-gray-50 min-h-screen">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            <a href="{{ route('manager.complexes.index') }}" class="text-sm font-semibold text-indigo-600 hover:text-indigo-800 inline-flex items-center gap-1.5">
                <i class="fa-solid fa-arrow-left"></i> Mes complexes
            </a>

            <!-- Fiche du complexe -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden md:flex">
                <div class="md:w-1/3">
                    @if($complex->image)
                        <img src="{{ asset('storage/' . $complex->image) }}" alt="{{ $complex->name }}" class="h-56 md:h-full w-full object-cover">
                    @else
                        <div class="h-56 md:h-full w-full bg-gradient-to-br from-indigo-500 via-indigo-600 to-emerald-500 flex items-center justify-center">
                            <i class="fa-solid fa-building text-6xl text-white/80"></i>
                        </div>
                    @endif
                </div>
                <div class="p-6 md:w-2/3 space-y-3">
                    <div class="flex items-start justify-between gap-3">
                        <h1 class="text-2xl font-black text-gray-900">{{ $complex->name }}</h1>
                        @include('manager.complexes._status', ['complex' => $complex])
                    </div>
                    <p class="text-sm text-gray-600 flex items-center gap-2"><i class="fa-solid fa-location-dot text-indigo-500"></i> {{ $complex->address }}, {{ $complex->city }}</p>
                    <p class="text-sm text-gray-600 flex items-center gap-2"><i class="fa-solid fa-phone text-indigo-500"></i> {{ $complex->phone }}</p>
                    @if($complex->description)
                        <p class="text-sm text-gray-600 leading-relaxed">{{ $complex->description }}</p>
                    @endif

                    <div class="flex flex-wrap items-center gap-3 pt-3 border-t border-gray-100">
                        @if($complex->is_approved)
                            <a href="{{ route('complexes.show', $complex) }}" class="px-3 py-1.5 text-xs font-semibold text-gray-700 bg-gray-100 hover:bg-gray-200 rounded-xl inline-flex items-center gap-1.5">
                                <i class="fa-solid fa-arrow-up-right-from-square"></i> Voir dans le catalogue
                            </a>
                        @endif
                        @can('update', $complex)
                            <a href="{{ route('manager.complexes.edit', $complex) }}" class="px-3 py-1.5 text-xs font-semibold text-white bg-indigo-600 hover:bg-indigo-700 rounded-xl inline-flex items-center gap-1.5">
                                <i class="fa-solid fa-pen-to-square"></i> Modifier
                            </a>
                        @endcan
                        @can('delete', $complex)
                            <form method="POST" action="{{ route('manager.complexes.destroy', $complex) }}" onsubmit="return confirm('Supprimer définitivement ce complexe et tous ses terrains ?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="px-3 py-1.5 text-xs font-semibold text-red-600 bg-red-50 hover:bg-red-100 rounded-xl inline-flex items-center gap-1.5">
                                    <i class="fa-solid fa-trash"></i> Supprimer
                                </button>
                            </form>
                        @endcan
                    </div>
                </div>
            </div>

            <!-- Terrains du complexe -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="p-6 border-b border-gray-100 flex items-center justify-between">
                    <h2 class="text-lg font-bold text-gray-900">Terrains ({{ $complex->fields->count() }})</h2>
                    @can('create', [App\Models\Field::class, $complex])
                        <a href="{{ route('manager.complexes.fields.create', $complex) }}" class="px-3 py-1.5 bg-emerald-500 hover:bg-emerald-600 text-white text-xs font-bold rounded-xl shadow transition inline-flex items-center gap-1.5">
                            <i class="fa-solid fa-plus"></i> Ajouter un terrain
                        </a>
                    @endcan
                </div>

                @include('manager.fields._table', ['fields' => $complex->fields])
            </div>
        </div>
    </div>
</x-app-layout>
