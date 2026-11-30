<x-app-layout>
    <div class="py-10 bg-gray-50 min-h-screen">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            <a href="{{ route('manager.complexes.show', $complex) }}" class="text-sm font-semibold text-indigo-600 hover:text-indigo-800 inline-flex items-center gap-1.5">
                <i class="fa-solid fa-arrow-left"></i> {{ $complex->name }}
            </a>

            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="p-6 border-b border-gray-100 flex items-center justify-between">
                    <h1 class="text-xl font-black text-gray-900">Terrains de {{ $complex->name }}</h1>
                    @can('create', [App\Models\Field::class, $complex])
                        <a href="{{ route('manager.complexes.fields.create', $complex) }}" class="px-3 py-1.5 bg-emerald-500 hover:bg-emerald-600 text-white text-xs font-bold rounded-xl shadow transition inline-flex items-center gap-1.5">
                            <i class="fa-solid fa-plus"></i> Ajouter un terrain
                        </a>
                    @endcan
                </div>

                @include('manager.fields._table', ['fields' => $fields])
            </div>

            <div>{{ $fields->links() }}</div>
        </div>
    </div>
</x-app-layout>
