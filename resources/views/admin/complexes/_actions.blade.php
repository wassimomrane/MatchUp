{{-- Actions d'administration d'un complexe. Variables : $complex --}}
<div class="flex items-center justify-end gap-4 text-xs font-semibold">
    @can('approve', $complex)
        @if($complex->is_approved)
            <form method="POST" action="{{ route('admin.complexes.revoke', $complex) }}">
                @csrf
                @method('PATCH')
                <button type="submit" class="text-amber-600 hover:text-amber-800 inline-flex items-center gap-1">
                    <i class="fa-solid fa-eye-slash"></i> Retirer
                </button>
            </form>
        @else
            <form method="POST" action="{{ route('admin.complexes.approve', $complex) }}">
                @csrf
                @method('PATCH')
                <button type="submit" class="text-emerald-600 hover:text-emerald-800 inline-flex items-center gap-1">
                    <i class="fa-solid fa-circle-check"></i> Approuver
                </button>
            </form>
        @endif
    @endcan

    @can('delete', $complex)
        <form method="POST" action="{{ route('admin.complexes.destroy', $complex) }}" onsubmit="return confirm('Supprimer définitivement ce complexe et tous ses terrains ?');">
            @csrf
            @method('DELETE')
            <button type="submit" class="text-red-600 hover:text-red-800 inline-flex items-center gap-1">
                <i class="fa-solid fa-trash"></i> Supprimer
            </button>
        </form>
    @endcan
</div>
