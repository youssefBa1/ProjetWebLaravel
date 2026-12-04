@if ($mediaSearch !== '')
    <section class="cp-panel space-y-4 p-6">
        <div>
            <p class="cp-eyebrow">Résultats externes</p>
            <h2 class="mt-1 text-xl font-semibold text-white">Choisissez un média à enregistrer localement</h2>
        </div>
        @if ($externalResults === [])
            <p class="text-[#a6a19a]">Aucun résultat ou fournisseur momentanément indisponible.</p>
        @else
            <div class="grid gap-3 sm:grid-cols-2">
                @foreach ($externalResults as $item)
                    <label class="flex cursor-pointer gap-3 rounded-xl border border-white/10 bg-white/[.03] p-3 hover:border-[#d7a84f]/60">
                        <input type="radio" name="external_selection" form="product-create-form" value="{{ $item['api_source'].'|'.$item['type'].'|'.$item['external_id'] }}" @checked(old('external_selection') === $item['api_source'].'|'.$item['type'].'|'.$item['external_id']) class="mt-1">
                        <div class="h-20 w-14 shrink-0 overflow-hidden rounded bg-[#242321] {{ $item['type'] === 'album' ? 'aspect-square w-20' : '' }}">
                            @if ($item['image_url'] ?? null)<img src="{{ $item['image_url'] }}" alt="{{ $item['title'] }}" loading="lazy" class="h-full w-full object-cover">@else<div class="flex h-full items-center justify-center p-1 text-center text-[10px] text-[#77736d]">Sans image</div>@endif
                        </div>
                        <span class="min-w-0"><strong class="block truncate text-white">{{ $item['title'] }}</strong><span class="mt-1 block text-xs text-[#d7a84f]">{{ ['movie' => 'Film', 'tv_show' => 'Série', 'album' => 'Album'][$item['type']] ?? $item['type'] }}</span>@if(!empty($item['artist_names']))<span class="mt-1 block truncate text-sm text-[#c1bdb5]">{{ implode(', ', $item['artist_names']) }}</span>@elseif($item['release_date'] ?? null)<span class="mt-1 block text-sm text-[#c1bdb5]">{{ substr($item['release_date'], 0, 4) }}</span>@endif</span>
                    </label>
                @endforeach
            </div>
        @endif
    </section>
@endif
