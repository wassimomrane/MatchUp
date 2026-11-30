<x-app-layout>
    <div class="py-10 bg-gray-50 min-h-screen">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            <a href="{{ route('admin.complexes.index') }}" class="text-sm font-semibold text-indigo-600 hover:text-indigo-800 inline-flex items-center gap-1.5">
                <i class="fa-solid fa-arrow-left"></i> Complexes sportifs
            </a>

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
                    <p class="text-sm text-gray-600 flex items-center gap-2"><i class="fa-solid fa-user-tie text-indigo-500"></i> {{ $complex->manager->name }} ({{ $complex->manager->email }})</p>
                    @if($complex->description)
                        <p class="text-sm text-gray-600 leading-relaxed">{{ $complex->description }}</p>
                    @endif
                    <div class="pt-3 border-t border-gray-100">
                        @include('admin.complexes._actions', ['complex' => $complex])
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                <h2 class="text-lg font-bold text-gray-900 mb-4">Terrains ({{ $complex->fields->count() }})</h2>
                <ul class="divide-y divide-gray-100 text-sm">
                    @forelse($complex->fields as $field)
                        <li class="py-3 flex items-center justify-between">
                            <div>
                                <span class="font-semibold text-gray-900">{{ $field->name }}</span>
                                <span class="block text-xs text-gray-500">{{ $field->sport->name }} &middot; {{ $field->surface_type }}</span>
                            </div>
                            <span class="font-bold text-indigo-600">{{ number_format($field->default_hourly_rate, 2) }} DT</span>
                        </li>
                    @empty
                        <li class="py-3 text-gray-400">Aucun terrain.</li>
                    @endforelse
                </ul>
            </div>
        </div>
    </div>
</x-app-layout>
