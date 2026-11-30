<x-app-layout>
    <div class="py-10 bg-gray-50 min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
                <div>
                    <a href="{{ route('admin.dashboard') }}" class="text-sm font-semibold text-indigo-600 hover:text-indigo-800 inline-flex items-center gap-1.5">
                        <i class="fa-solid fa-arrow-left"></i> Espace Administration
                    </a>
                    <h1 class="text-2xl font-black text-gray-900 mt-2">Complexes sportifs</h1>
                </div>

                <div class="inline-flex rounded-xl bg-white border border-gray-100 p-1 shadow-sm text-xs font-semibold">
                    @foreach([null => 'Tous', 'pending' => 'En attente', 'approved' => 'Approuvés'] as $value => $label)
                        <a href="{{ route('admin.complexes.index', array_filter(['status' => $value])) }}"
                           class="px-3 py-1.5 rounded-lg transition {{ $status == $value ? 'bg-indigo-600 text-white' : 'text-gray-600 hover:bg-gray-50' }}">
                            {{ $label }}
                        </a>
                    @endforeach
                </div>
            </div>

            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-100">
                    <thead class="bg-gray-50 text-xs font-bold text-gray-500 uppercase tracking-wider text-left">
                        <tr>
                            <th class="px-6 py-3">Complexe</th>
                            <th class="px-6 py-3">Gérant</th>
                            <th class="px-6 py-3">Terrains</th>
                            <th class="px-6 py-3">Statut</th>
                            <th class="px-6 py-3 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 text-sm">
                        @forelse($complexes as $complex)
                            <tr class="hover:bg-gray-50/50">
                                <td class="px-6 py-4">
                                    <a href="{{ route('admin.complexes.show', $complex) }}" class="font-bold text-gray-900 hover:text-indigo-600">{{ $complex->name }}</a>
                                    <span class="block text-xs text-gray-500">{{ $complex->city }} &middot; créé le {{ $complex->created_at->translatedFormat('d M Y') }}</span>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="text-gray-800">{{ $complex->manager->name }}</span>
                                    <span class="block text-xs text-gray-500">{{ $complex->manager->email }}</span>
                                </td>
                                <td class="px-6 py-4 text-gray-700">{{ $complex->fields_count }}</td>
                                <td class="px-6 py-4">@include('manager.complexes._status', ['complex' => $complex])</td>
                                <td class="px-6 py-4">
                                    @include('admin.complexes._actions', ['complex' => $complex])
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-8 text-center text-gray-400">Aucun complexe à afficher.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div>{{ $complexes->links() }}</div>
        </div>
    </div>
</x-app-layout>
