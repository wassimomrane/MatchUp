<x-app-layout>
    <div class="py-10 bg-gray-50 min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h1 class="text-3xl font-black text-gray-900 mb-8 flex items-center gap-2">
                <i class="fa-solid fa-shield-halved text-purple-600"></i>
                Espace Administration
            </h1>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
                    <p class="text-xs font-semibold text-gray-500 uppercase">Utilisateurs</p>
                    <p class="text-2xl font-bold text-gray-900 mt-2">{{ $stats['total_users'] }}</p>
                </div>
                <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
                    <p class="text-xs font-semibold text-gray-500 uppercase">Complexes</p>
                    <p class="text-2xl font-bold text-gray-900 mt-2">{{ $stats['total_complexes'] }}</p>
                </div>
                <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
                    <p class="text-xs font-semibold text-gray-500 uppercase">En attente d'approbation</p>
                    <p class="text-2xl font-bold text-amber-600 mt-2">{{ $stats['pending_complexes'] }}</p>
                </div>
                <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
                    <p class="text-xs font-semibold text-gray-500 uppercase">Réservations totales</p>
                    <p class="text-2xl font-bold text-indigo-600 mt-2">{{ $stats['total_bookings'] }}</p>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>