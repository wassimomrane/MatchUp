<x-app-layout>
    <div class="py-10 bg-gray-50 min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
                <div>
                    <h1 class="text-2xl font-black text-gray-900">Mes complexes</h1>
                    <p class="text-sm text-gray-500">Gérez vos complexes sportifs et leurs terrains.</p>
                </div>
                @can('create', App\Models\Complex::class)
                    <a href="{{ route('manager.complexes.create') }}" class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold rounded-xl shadow transition inline-flex items-center gap-2">
                        <i class="fa-solid fa-plus"></i> Nouveau complexe
                    </a>
                @endcan
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @forelse($complexes as $complex)
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden flex flex-col">
                        <a href="{{ route('manager.complexes.show', $complex) }}" class="block">
                            @if($complex->image)
                                <img src="{{ asset('storage/' . $complex->image) }}" alt="{{ $complex->name }}" class="h-36 w-full object-cover">
                            @else
                                <div class="h-36 w-full bg-gradient-to-br from-indigo-500 via-indigo-600 to-emerald-500 flex items-center justify-center">
                                    <i class="fa-solid fa-building text-4xl text-white/80"></i>
                                </div>
                            @endif
                        </a>
                        <div class="p-5 flex-1 flex flex-col justify-between gap-4">
                            <div>
                                <div class="flex items-center justify-between gap-2">
                                    <h2 class="font-bold text-gray-900">
                                        <a href="{{ route('manager.complexes.show', $complex) }}" class="hover:text-indigo-600">{{ $complex->name }}</a>
                                    </h2>
                                    @include('manager.complexes._status', ['complex' => $complex])
                                </div>
                                <p class="text-xs text-gray-500 mt-1 flex items-center gap-1.5"><i class="fa-solid fa-location-dot"></i> {{ $complex->address }}, {{ $complex->city }}</p>
                                <p class="text-xs text-gray-500 mt-1 flex items-center gap-1.5"><i class="fa-solid fa-table-cells-large"></i> {{ $complex->fields_count }} terrain(s)</p>
                            </div>

                            <div class="flex items-center justify-between pt-3 border-t border-gray-100 text-xs font-semibold">
                                <a href="{{ route('manager.complexes.show', $complex) }}" class="text-indigo-600 hover:underline inline-flex items-center gap-1">
                                    <i class="fa-solid fa-eye"></i> Gérer
                                </a>
                                <div class="flex items-center gap-4">
                                    @can('update', $complex)
                                        <a href="{{ route('manager.complexes.edit', $complex) }}" class="text-gray-600 hover:text-gray-900 inline-flex items-center gap-1">
                                            <i class="fa-solid fa-pen-to-square"></i> Modifier
                                        </a>
                                    @endcan
                                    @can('delete', $complex)
                                        <form method="POST" action="{{ route('manager.complexes.destroy', $complex) }}" onsubmit="return confirm('Supprimer définitivement ce complexe et tous ses terrains ?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-600 hover:text-red-800 inline-flex items-center gap-1">
                                                <i class="fa-solid fa-trash"></i> Supprimer
                                            </button>
                                        </form>
                                    @endcan
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full text-center py-12 bg-white rounded-2xl border border-gray-100">
                        <i class="fa-solid fa-building text-4xl text-gray-300 mb-3"></i>
                        <p class="text-gray-500">Vous n'avez encore aucun complexe.</p>
                        <a href="{{ route('manager.complexes.create') }}" class="mt-3 inline-flex items-center gap-2 text-sm font-semibold text-indigo-600 hover:underline">
                            <i class="fa-solid fa-plus"></i> Créer mon premier complexe
                        </a>
                    </div>
                @endforelse
            </div>

            <div>{{ $complexes->links() }}</div>
        </div>
    </div>
</x-app-layout>
