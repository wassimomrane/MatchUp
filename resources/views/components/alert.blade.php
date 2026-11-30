@php
    $variants = [
        'success' => ['icon' => 'fa-circle-check', 'classes' => 'bg-emerald-50 border-emerald-500 text-emerald-800', 'iconColor' => 'text-emerald-500'],
        'error' => ['icon' => 'fa-circle-exclamation', 'classes' => 'bg-red-50 border-red-500 text-red-800', 'iconColor' => 'text-red-500'],
        'warning' => ['icon' => 'fa-triangle-exclamation', 'classes' => 'bg-amber-50 border-amber-500 text-amber-800', 'iconColor' => 'text-amber-500'],
    ];
@endphp

@foreach ($variants as $type => $variant)
    @if (session($type))
        <div x-data="{ show: true }" x-show="show" x-transition.opacity.duration.200ms
             role="{{ $type === 'success' ? 'status' : 'alert' }}"
             {{ $attributes->merge(['class' => "flex items-start gap-3 p-4 border-l-4 rounded-r-xl text-sm shadow-sm {$variant['classes']}"]) }}>
            <i class="fa-solid {{ $variant['icon'] }} {{ $variant['iconColor'] }} mt-0.5"></i>
            <span class="flex-1">{{ session($type) }}</span>
            <button type="button" @click="show = false" class="opacity-60 hover:opacity-100 transition" aria-label="Fermer la notification">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>
    @endif
@endforeach
