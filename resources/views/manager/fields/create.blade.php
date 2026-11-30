<x-app-layout>
    <div class="py-10 bg-gray-50 min-h-screen">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            <a href="{{ route('manager.complexes.show', $complex) }}" class="text-sm font-semibold text-indigo-600 hover:text-indigo-800 inline-flex items-center gap-1.5">
                <i class="fa-solid fa-arrow-left"></i> {{ $complex->name }}
            </a>

            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                <h1 class="text-2xl font-black text-gray-900 flex items-center gap-2">
                    <i class="fa-solid fa-table-cells-large text-indigo-600"></i> Nouveau terrain
                </h1>
                <p class="text-sm text-gray-500 mt-1">Ajout d'un terrain au complexe {{ $complex->name }}.</p>

                <form method="POST" action="{{ route('manager.complexes.fields.store', $complex) }}" enctype="multipart/form-data" class="mt-6 space-y-6">
                    @csrf

                    @include('manager.fields._form', ['field' => null])

                    <div class="flex justify-end gap-3 pt-4 border-t border-gray-100">
                        <a href="{{ route('manager.complexes.show', $complex) }}" class="px-4 py-2 text-sm font-semibold text-gray-600 hover:text-gray-800">Annuler</a>
                        <button type="submit" class="px-5 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-bold rounded-xl shadow transition inline-flex items-center gap-2">
                            <i class="fa-solid fa-floppy-disk"></i> Ajouter le terrain
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
