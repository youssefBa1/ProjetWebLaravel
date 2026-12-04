@if ($paginator->hasPages())
    <nav role="navigation" aria-label="{{ __('Pagination Navigation') }}" class="flex flex-wrap items-center justify-between gap-3 text-sm">
        <p class="text-[#77736d]">{{ $paginator->firstItem() }}–{{ $paginator->lastItem() }} sur {{ $paginator->total() }}</p>
        <div class="flex gap-2">
            @if ($paginator->onFirstPage())
                <span class="rounded-full border border-white/10 px-3 py-2 text-[#55524d]">Précédent</span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="cp-button-ghost px-3 py-2 text-sm">Précédent</a>
            @endif
            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="cp-button px-3 py-2 text-sm">Suivant</a>
            @else
                <span class="rounded-full border border-white/10 px-3 py-2 text-[#55524d]">Suivant</span>
            @endif
        </div>
    </nav>
@endif
