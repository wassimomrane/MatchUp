@if($complex->is_approved)
    <span class="shrink-0 px-2 py-0.5 bg-emerald-100 text-emerald-800 rounded-full text-[11px] font-bold inline-flex items-center gap-1">
        <i class="fa-solid fa-circle-check"></i> Approuvé
    </span>
@else
    <span class="shrink-0 px-2 py-0.5 bg-amber-100 text-amber-800 rounded-full text-[11px] font-bold inline-flex items-center gap-1">
        <i class="fa-solid fa-hourglass-half"></i> En attente
    </span>
@endif
