@extends('layouts.app')
@section('title', 'Boutique')
@section('content')
<div class="space-y-6"><div><h1 class="text-3xl font-semibold">Boutique</h1><p class="text-stone-600">Vinyles et Blu-ray disponibles.</p></div>
    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 md:grid-cols-3">@foreach($products as $product)<a href="{{ route('shop.products.show',$product) }}" class="overflow-hidden rounded-lg border bg-white shadow-sm"><img src="{{ $product->media->image_url }}" alt="{{ $product->media->title }}" class="aspect-square w-full object-cover" onerror="this.hidden=true;this.nextElementSibling.hidden=false"><div hidden class="flex aspect-square items-center justify-center bg-stone-200">Image indisponible</div><div class="p-4"><h2 class="font-semibold">{{ $product->name }}</h2><p class="text-sm text-stone-600">{{ $product->media->title }} · {{ strtoupper($product->format) }}</p><p class="mt-2 font-semibold">{{ number_format($product->price,2,',',' ') }} €</p><p class="text-sm text-emerald-700">{{ $product->stock }} disponible(s)</p></div></a>@endforeach</div>
    {{ $products->links() }}
</div>
@endsection
