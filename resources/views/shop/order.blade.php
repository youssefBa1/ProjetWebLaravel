@extends('layouts.app')

@section('title', 'Confirmation de commande')

@section('content')
    <div class="mx-auto max-w-3xl space-y-8">
        <div>
            <p class="cp-eyebrow">Merci pour votre commande</p>
            <h1 class="mt-2 text-4xl font-black text-white">Commande #{{ $order->id }}</h1>
            <p class="mt-3 text-[#a6a19a]">
                Statut :
                <span class="font-semibold text-emerald-300">
                    {{ $order->status === 'confirmed' ? 'Confirmée' : 'Annulée' }}
                </span>
            </p>
        </div>

        <div class="space-y-3">
            @foreach ($order->items as $item)
                <article class="cp-panel flex flex-wrap items-center justify-between gap-4 p-5">
                    <div>
                        <h2 class="font-semibold text-white">{{ $item->product->name }}</h2>
                        <p class="mt-1 text-sm text-[#a6a19a]">
                            {{ $item->quantity }} × {{ number_format($item->unit_price, 2, ',', ' ') }} €
                        </p>
                    </div>
                    <p class="font-semibold text-[#d7a84f]">
                        {{ number_format($item->quantity * $item->unit_price, 2, ',', ' ') }} €
                    </p>
                </article>
            @endforeach
        </div>

        <div class="flex justify-between border-t border-white/10 pt-5 text-xl">
            <span class="text-[#a6a19a]">Total</span>
            <strong class="text-white">{{ number_format($order->total, 2, ',', ' ') }} €</strong>
        </div>
    </div>
@endsection
